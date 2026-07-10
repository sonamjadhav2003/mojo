<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Story_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    // Get all stories, newest first
    public function get_all_stories($status = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('story_master');
        return $query->result();
    }

    // Insert a new story, returns the new story's ID
    public function insert_story($data)
    {
        $insert_data = array(
            'title'      => $data['title'],
            'category'   => $data['category'],
            'author'     => $data['author'],
            'status'     => 'draft', // always starts as draft
            'created_at' => date('Y-m-d H:i:s'),
        );

        $this->db->insert('story_master', $insert_data);
        return $this->db->insert_id(); // gives us the new row's ID
    }

    // Get one story by ID
    public function get_story($id)
    {
        return $this->db->get_where('story_master', array('id' => $id))->row();
    }


// ---------- SLIDES ----------

    public function get_slides($story_id)
    {
        return $this->db->where('story_id', $story_id)
                         ->order_by('slide_order', 'ASC')
                         ->get('story_slides')->result();
    }

    public function get_slide($id)
    {
        return $this->db->get_where('story_slides', array('id' => $id))->row();
    }

    public function count_slides($story_id)
    {
        return $this->db->where('story_id', $story_id)->count_all_results('story_slides');
    }

    public function insert_slide($data)
    {
        $next_order = $this->count_slides($data['story_id']) + 1;

        $insert_data = array(
            'story_id'         => $data['story_id'],
            'slide_order'      => $next_order,
            'background_image' => $data['background_image'],
            'headline'         => $data['headline'],
            'subheadline'      => $data['subheadline'],
            'button_text'      => $data['button_text'],
            'button_url'       => $data['button_url'],
            'created_at'       => date('Y-m-d H:i:s'),
        );

        return $this->db->insert('story_slides', $insert_data);
    }

    public function update_slide($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update('story_slides', $data);
    }

    public function delete_slide($id)
    {
        $slide = $this->get_slide($id);
        $this->db->where('id', $id)->delete('story_slides');
        $this->resequence_slides($slide->story_id); // keep order numbers clean: 1,2,3...
        return $slide; // return it so controller can delete the image file too
    }

    public function resequence_slides($story_id)
    {
        $slides = $this->get_slides($story_id);
        $i = 1;
        foreach ($slides as $s) {
            $this->db->where('id', $s->id)->update('story_slides', array('slide_order' => $i));
            $i++;
        }
    }

    public function duplicate_slide($id)
    {
        $slide = $this->get_slide($id);
        if ($this->count_slides($slide->story_id) >= 5) {
            return false; // hard cap enforced here too, not just in the UI
        }
        $insert_data = array(
            'story_id'         => $slide->story_id,
            'slide_order'      => $this->count_slides($slide->story_id) + 1,
            'background_image' => $slide->background_image,
            'headline'         => $slide->headline,
            'subheadline'      => $slide->subheadline,
            'button_text'      => $slide->button_text,
            'button_url'       => $slide->button_url,
            'created_at'       => date('Y-m-d H:i:s'),
        );
        $this->db->insert('story_slides', $insert_data);
        return true;
    }

    public function move_slide($id, $direction)
    {
        $slide = $this->get_slide($id);

        $this->db->where('story_id', $slide->story_id);
        if ($direction == 'up') {
            $this->db->where('slide_order <', $slide->slide_order);
            $this->db->order_by('slide_order', 'DESC');
        } else {
            $this->db->where('slide_order >', $slide->slide_order);
            $this->db->order_by('slide_order', 'ASC');
        }
        $swap_with = $this->db->limit(1)->get('story_slides')->row();

        if ($swap_with) {
            $this->db->where('id', $slide->id)->update('story_slides', array('slide_order' => $swap_with->slide_order));
            $this->db->where('id', $swap_with->id)->update('story_slides', array('slide_order' => $slide->slide_order));
        }
    }

    // ---------- LOGO ----------

    public function update_logo($story_id, $logo_path)
    {
        return $this->db->where('id', $story_id)->update('story_master', array('logo_image' => $logo_path));
    }

    

}