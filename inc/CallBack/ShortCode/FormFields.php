<?php

namespace Hirez\JobManager\CallBack\ShortCode;

if (!defined('ABSPATH')) {
    exit;
}

class FormFields
{

    /**
     * GET helper with Basic Auth + robust error handling.
     *
     * @param string $url
     * @param string $username  API key or username for Basic auth
     * @param string $password  API secret/password ('' if not used)
     * @param array  $headers   Extra headers
     * @return array|WP_Error   Decoded JSON array on success, WP_Error on failure
     */
    public static function fetch_data($url, $username, $password = '', $headers = [])
    {
        if (!$username && $password === '') {
            return new WP_Error('hjm_missing_creds', 'API credentials are missing.');
        }

        $args = [
            'timeout' => 20,
            'headers' => array_merge([
                'Authorization' => 'Basic ' . $username,
                'Accept'        => 'application/json',
            ], $headers),
        ];

        $res = wp_remote_get($url, $args);

        if (is_wp_error($res)) {
            return new WP_Error('hjm_http_error', $res->get_error_message(), ['error' => $res]);
        }

        $code = wp_remote_retrieve_response_code($res);
        $body = wp_remote_retrieve_body($res);
        $json = json_decode($body, true);

        // Non-2xx → return a WP_Error with any server-provided message
        if ($code < 200 || $code >= 300) {
            $api_msg = $json['errors'][0]['message'] ?? 'HTTP ' . $code . ' from API';
            return new WP_Error('hjm_api_error', $api_msg, [
                'status'  => $code,
                'body'    => $body,
                'headers' => wp_remote_retrieve_headers($res),
            ]);
        }

        if (json_last_error() !== JSON_ERROR_NONE) {
            return new WP_Error('hjm_json_error', 'Failed to parse API JSON: ' . json_last_error_msg(), [
                'body' => $body,
            ]);
        }

        return $json;
    }

    /**
     * Dynamic WordPress Form Generator
     * This function generates a form based on Hirez API response.
     */

    public static function render_dynamic_form($form_data)
    {
        $post_id = $form_data['postId'];
        $field_groups = $form_data['fieldGroups'];
        $field_order = $form_data['fieldOrder']; ?>



        <form id="job-application-form" method="post" enctype="multipart/form-data">

            <input type="hidden" name="action" value="submit_job_application">
            <input type="hidden" name="post_id" value="<?php echo esc_attr($post_id); ?>">
            <?php wp_nonce_field('job_application_form', 'job_application_nonce'); ?>

            <?php

            $all_fields = array();

            foreach ($field_groups as $group_name => $fields) {
                if ($group_name === 'policies') {
                    foreach ($fields as $field) {
                        $all_fields[$field['fieldId']] = array_merge($field, array('group' => $group_name));
                    }
                } else {
                    foreach ($fields as $field) {
                        $all_fields[$field['fieldId']] = array_merge($field, array('group' => $group_name));
                    }
                }
            }

            // Render fields in the specified order
            foreach ($field_order as $field_id) {
                if (isset($all_fields[$field_id])) {
                    $field = $all_fields[$field_id];
                    self::render_form_field($field);
                }
            }

            // Render policies 
            if (isset($field_groups['policies'])) {
                foreach ($field_groups['policies'] as $policy) {
                    self::render_form_field($policy);
                }
            }
            ?>

            <div class="form-group">
                <button type="submit" name="submit_application">Submit Application</button>
            </div>

        </form>
    <?php

    }

    /**
     * Render individual form field based on type
     */

    private static function render_form_field($field)
    {
        $field_id = $field['fieldId'];
        $label = $field['label'];
        $placeholder = isset($field['placeholder']) ? $field['placeholder'] : '';
        $type = $field['type'];
        $group = $field['group'] ?? 'questionnaire'; // Default fallback
        $required = isset($field['required']) && $field['required'] ? true : false;
        $required_attr = $required ? 'required' : '';
        $required_mark = $required ? '<span class="required">*</span>' : '';

    ?>
        <div class="form-group field-<?php echo esc_attr($type); ?>" id="field-<?php echo esc_attr($field_id); ?>">

            <?php if ($type !== 'checkbox' && !isset($field['html'])): ?>
                <label for="<?php echo esc_attr($field_id); ?>">
                    <?php echo esc_html($label); ?><?php echo $required_mark; ?>
                </label>
            <?php endif; ?>

            <?php
            switch ($type) {
                case 'text':
                case 'email':
                case 'tel':
                case 'url':
            ?>
                    <input
                        type="<?php echo esc_attr($type); ?>"
                        id="<?php echo esc_attr($field_id); ?>"
                        name="<?php echo esc_attr($field_id); ?>"
                        placeholder="<?php echo esc_attr($placeholder); ?>"
                        data-group="<?php echo esc_attr($group); ?>"
                        <?php echo $required_attr; ?>>
                <?php
                    break;

                case 'textarea':
                ?>
                    <textarea
                        id="<?php echo esc_attr($field_id); ?>"
                        name="<?php echo esc_attr($field_id); ?>"
                        placeholder="<?php echo esc_attr($placeholder); ?>"
                        data-group="<?php echo esc_attr($group); ?>"
                        rows="4"
                        <?php echo $required_attr; ?>></textarea>
                <?php
                    break;

                case 'dropdown':
                    $options = isset($field['options']) ? $field['options'] : array();
                ?>
                    <select
                        id="<?php echo esc_attr($field_id); ?>"
                        name="<?php echo esc_attr($field_id); ?>"
                        data-group="<?php echo esc_attr($group); ?>"
                        <?php echo $required_attr; ?>>
                        <option value=""><?php echo esc_html($placeholder); ?></option>
                        <?php foreach ($options as $option): ?>
                            <option value="<?php echo esc_attr($option); ?>">
                                <?php echo esc_html($option); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php
                    break;

                case 'resume':
                ?>
                    <input
                        type="file"
                        id="<?php echo esc_attr($field_id); ?>"
                        name="<?php echo esc_attr($field_id); ?>"
                        data-group="<?php echo esc_attr($group); ?>"
                        accept=".pdf,.doc,.docx"
                        <?php echo $required_attr; ?>>
                    <small>Accepted formats: PDF, DOC, DOCX</small>
                    <?php
                    break;

                case 'checkbox':
                    if (isset($field['html'])) {
                    ?>
                        <label>
                            <input
                                type="checkbox"
                                id="<?php echo esc_attr($field_id); ?>"
                                name="<?php echo esc_attr($field_id); ?>"
                                data-group="<?php echo esc_attr($group); ?>"
                                value="1"
                                <?php echo $required_attr; ?>>
                            <?php echo wp_kses_post($field['html']); ?>
                        </label>
                    <?php
                    }
                    break;

                default:
                    ?>
                    <input
                        type="text"
                        id="<?php echo esc_attr($field_id); ?>"
                        name="<?php echo esc_attr($field_id); ?>"
                        placeholder="<?php echo esc_attr($placeholder); ?>"
                        data-group="<?php echo esc_attr($group); ?>"
                        <?php echo $required_attr; ?>>
            <?php
                    break;
            }
            ?>

        </div>
<?php
    }
}
