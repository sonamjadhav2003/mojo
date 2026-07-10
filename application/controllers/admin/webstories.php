<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Webstories extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Story_model');
    }

    public function index()
    {
        $data['stories'] = $this->Story_model->get_all_stories();
        $data['page_title'] = 'Web Stories';
        $this->load->view('admin/webstories/list', $data); // ← updated path
    }

    public function create()
    {
        $data['page_title'] = 'Create New Story';
        $this->load->view('admin/webstories/form', $data); // ← updated path
    }

    public function save()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Story Title', 'required');
        $this->form_validation->set_rules('category', 'Category', 'required');
        $this->form_validation->set_rules('author', 'Author', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['page_title'] = 'Create New Story';
            $this->load->view('admin/webstories/form', $data); // ← updated path
        } else {
            $post_data = array(
                'title'    => $this->input->post('title'),
                'category' => $this->input->post('category'),
                'author'   => $this->input->post('author'),
            );
            $story_id = $this->Story_model->insert_story($post_data);
            redirect('admin/webstories/editor/' . $story_id); // ← updated redirect
        }
    }


    // Slide Editor page: admin/webstories/editor/5
    public function editor($story_id)
    {
        $story = $this->Story_model->get_story($story_id);
        if (!$story) {
            show_404();
        }

        $data['story']       = $story;
        $data['slides']      = $this->Story_model->get_slides($story_id);
        $data['slide_count'] = $this->Story_model->count_slides($story_id);
        $data['page_title']  = 'Slide Editor - ' . $story->title;

        $this->load->view('admin/webstories/editor', $data);
    }

    // Handles the "Add Slide" form submission
    public function add_slide()
    {
        $story_id = $this->input->post('story_id');

        if ($this->Story_model->count_slides($story_id) >= 5) {
            redirect('admin/webstories/editor/' . $story_id);
            return;
        }

        $upload_path = './uploads/slides/';
        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size']      = 2048; // KB (2MB)
        $config['encrypt_name']  = TRUE; // avoids filename clashes

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('background_image')) {
            // upload failed - show error (kept simple for now)
            echo $this->upload->display_errors();
            return;
        }

        $file_data = $this->upload->data();

        $slide_data = array(
            'story_id'         => $story_id,
            'background_image' => 'uploads/slides/' . $file_data['file_name'],
            'headline'         => $this->input->post('headline'),
            'subheadline'      => $this->input->post('subheadline'),
            'button_text'      => $this->input->post('button_text'),
            'button_url'       => $this->input->post('button_url'),
        );

        $this->Story_model->insert_slide($slide_data);
        redirect('admin/webstories/editor/' . $story_id);
    }

    public function delete_slide($id)
    {
        $slide = $this->Story_model->delete_slide($id);

        // remove the actual image file from the server too
        $file_path = FCPATH . $slide->background_image;
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        redirect('admin/webstories/editor/' . $slide->story_id);
    }

    public function duplicate_slide($id)
    {
        $slide = $this->Story_model->get_slide($id);
        $this->Story_model->duplicate_slide($id);
        redirect('admin/webstories/editor/' . $slide->story_id);
    }

    public function move_slide($id, $direction)
    {
        $slide = $this->Story_model->get_slide($id);
        $this->Story_model->move_slide($id, $direction);
        redirect('admin/webstories/editor/' . $slide->story_id);
    }

    // One-time logo upload for the story
    public function upload_logo()
    {
        $story_id = $this->input->post('story_id');

        $config['upload_path']   = './uploads/logos/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size']      = 1024; // 1MB, logos are small
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('logo_image')) {
            echo $this->upload->display_errors();
            return;
        }

        $file_data = $this->upload->data();
        $this->Story_model->update_logo($story_id, 'uploads/logos/' . $file_data['file_name']);

        redirect('admin/webstories/editor/' . $story_id);
    }
}