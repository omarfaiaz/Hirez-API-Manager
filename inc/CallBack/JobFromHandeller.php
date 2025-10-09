<?php

namespace Hirez\JobManager\CallBack;

if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class JobFromHandeller
 * @package Hirez\JobManager\CallBack
 */
class JobFromHandeller
{
    public static function submit_job_application()
    {
        // Enable error reporting for debugging
        error_log('=== AJAX Handler Called ===');

        // Verify nonce
        if (!wp_verify_nonce($_POST['job_application_nonce'], 'job_application_form')) {
            error_log('Nonce verification failed');
            wp_send_json_error(['message' => 'Security check failed']);
            return;
        }

        $post_id = sanitize_text_field($_POST['post_id'] ?? '');
        if (empty($post_id)) {
            error_log('Post ID is missing');
            wp_send_json_error(['message' => 'Post ID is required']);
            return;
        }

        // Get field groups from JSON string
        $field_groups_json = stripslashes($_POST['field_groups']);
        $field_groups = json_decode($field_groups_json, true);
        error_log('Field groups: ' . print_r($field_groups, true));

        // Prepare the data structure
        $submission_data = [
            'profile' => new \stdClass(),
            'customFields' => new \stdClass(),
            'questionnaire' => new \stdClass(),
            'policies' => new \stdClass(),
            'source' => 'WordPress Plugin'
        ];

        // Process form fields dynamically based on their groups
        foreach ($_POST as $field_name => $field_value) {
            // Skip system fields
            if (in_array($field_name, ['action', 'job_application_nonce', 'post_id', 'field_groups'])) {
                continue;
            }

            $field_group = $field_groups[$field_name] ?? 'questionnaire';

            // Sanitize the value
            $sanitized_value = sanitize_text_field($field_value);

            // Convert checkbox values to boolean for policies
            if ($field_group === 'policies') {
                $sanitized_value = !empty($field_value);
            }

            // Ensure group becomes an array when first data is added
            switch ($field_group) {
                case 'profile':
                    if (is_object($submission_data['profile'])) {
                        $submission_data['profile'] = [];
                    }
                    $submission_data['profile'][$field_name] = $sanitized_value;
                    break;
                case 'customFields':
                    if (is_object($submission_data['customFields'])) {
                        $submission_data['customFields'] = [];
                    }
                    $submission_data['customFields'][$field_name] = $sanitized_value;
                    break;
                case 'policies':
                    if (is_object($submission_data['policies'])) {
                        $submission_data['policies'] = [];
                    }
                    $submission_data['policies'][$field_name] = $sanitized_value;
                    break;
                case 'questionnaire':
                default:
                    if (is_object($submission_data['questionnaire'])) {
                        $submission_data['questionnaire'] = [];
                    }
                    $submission_data['questionnaire'][$field_name] = $sanitized_value;
                    break;
            }
        }

        // Handle file upload (resume) separately
        foreach ($_FILES as $field_name => $file) {
            if (!empty($file) && $file['error'] === UPLOAD_ERR_OK) {
                $field_group = $field_groups[$field_name] ?? 'profile';
                $file_data = self::process_file_upload($file);

                if (!is_wp_error($file_data)) {
                    // Ensure target group exists as array
                    switch ($field_group) {
                        case 'profile':
                            if (is_object($submission_data['profile'])) {
                                $submission_data['profile'] = [];
                            }
                            $submission_data['profile'][$field_name] = $file_data;
                            break;
                        case 'customFields':
                            if (is_object($submission_data['customFields'])) {
                                $submission_data['customFields'] = [];
                            }
                            $submission_data['customFields'][$field_name] = $file_data;
                            break;
                        default:
                            if (is_object($submission_data['questionnaire'])) {
                                $submission_data['questionnaire'] = [];
                            }
                            $submission_data['questionnaire'][$field_name] = $file_data;
                            break;
                    }
                } else {
                    error_log('File upload error: ' . $file_data->get_error_message());
                    wp_send_json_error(['message' => $file_data->get_error_message()]);
                    return;
                }
            }
        }

        // Debug log the organized data
        error_log('Organized submission data: ' . print_r($submission_data, true));

        // Submit to API
        $api_result = self::submit_to_api($post_id, $submission_data);

        if (is_wp_error($api_result)) {
            error_log('API submission failed: ' . $api_result->get_error_message());
            wp_send_json_error(['message' => $api_result->get_error_message()]);
        } else {
            error_log('API submission successful');
            wp_send_json_success([
                'message' => 'Application submitted successfully!',
                'data' => $api_result
            ]);
        }
    }

    private static function process_file_upload($file)
    {
        $allowed_types = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];

        if (!in_array($file['type'], $allowed_types)) {
            return new \WP_Error('invalid_file_type', 'Only PDF, DOC, and DOCX files are allowed');
        }

        if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
            return new \WP_Error('file_too_large', 'File size must be less than 5MB');
        }

        $file_content = file_get_contents($file['tmp_name']);
        $base64_content = base64_encode($file_content);

        return [
            'fileName' => sanitize_file_name($file['name']),
            'fileContent' => $base64_content,
            'mimeType' => $file['type']
        ];
    }

    private static function submit_to_api($post_id, $data)
    {
        $api_config = get_option('hjm_api_config', '');
        $api_username = $api_config['api_username'] ?? '';
        $base_url = 'https://openapi.hiretual.com';

        if (empty($api_username)) {
            return new \WP_Error('missing_api_config', 'API configuration is missing');
        }

        $api_url = $base_url . '/v1/posts/' . $post_id . '/application-form/submit';

        $args = [
            'method' => 'POST',
            'timeout' => 30,
            'headers' => [
                'Authorization' => 'Basic ' . $api_username,
                'Content-Type' => 'application/json',
            ],
            'body' => json_encode($data)
        ];

        error_log('API Request URL: ' . $api_url);
        error_log('API Request Body: ' . json_encode($data, JSON_PRETTY_PRINT));

        $response = wp_remote_request($api_url, $args);

        if (is_wp_error($response)) {
            return $response;
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);

        error_log('API Response Code: ' . $response_code);
        error_log('API Response Body: ' . $response_body);

        if ($response_code >= 200 && $response_code < 300) {
            return json_decode($response_body, true);
        } else {
            $error_data = json_decode($response_body, true);
            $error_message = $error_data['message'] ?? 'API submission failed';
            return new \WP_Error('api_error', $error_message, ['status' => $response_code]);
        }
    }
}
