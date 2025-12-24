<?php

class ControllerExtensionModuleMultilangReviews extends Controller {
    public function index() {
        $this->load->language('extension/module/multilang_reviews');
        $this->document->setTitle($this->language->get('heading_title'));
        $this->response->setOutput('');
    }

    public function install() {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "review_description` (
                `review_id` INT NOT NULL,
                `language_id` INT NOT NULL,
                `text` TEXT NOT NULL,
                PRIMARY KEY (`review_id`, `language_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ");

        // Get default STORE language (not admin language!)
        $store_language_code = $this->config->get('config_language');
        $query = $this->db->query("
            SELECT language_id FROM `" . DB_PREFIX . "language`
            WHERE code = '" . $this->db->escape($store_language_code) . "'
            LIMIT 1
        ");
        
        if ($query->num_rows) {
            $language_id = (int)$query->row['language_id'];
            
            // Migrate existing reviews to review_description table
            $this->db->query("
                INSERT IGNORE INTO `" . DB_PREFIX . "review_description` (review_id, language_id, text)
                SELECT review_id, '" . (int)$language_id . "', text
                FROM `" . DB_PREFIX . "review`
                WHERE text IS NOT NULL AND text != ''
            ");
        }
    }

    public function uninstall() {
        $this->db->query("
            DROP TABLE IF EXISTS `" . DB_PREFIX . "review_description`
        ");
        
        $this->db->query("
            DELETE FROM `" . DB_PREFIX . "modification`
            WHERE code = 'multilang_reviews'
        ");
    }
}
