<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_redirect extends CI_Controller {

    public function index() {
        // Redirect to CMS page so assets work correctly
        redirect(base_url('cms/index.php'));
    }
}
