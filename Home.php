<?php
namespace App\Controllers;
use App\Models\Common_model;
use Config\App;
class Home extends BaseController
{
    protected $session;
    protected $Common_model;
    protected $db;
    public function __construct()
    {    
        date_default_timezone_set('Asia/Kolkata');
        $this->session = session();
        $this->Common_model = new Common_model();
        $this->db = \Config\Database::connect();
        helper('email');
        $this->email = \Config\Services::email();
        $this->config = new \Config\App();    
    }
         
    /* Index Page */
    public function index()
    {
        echo view('web/index');
        /*$data['page_name'] = '';
        $where = array('status=' => 'active');
        $data['settings'] = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');
        $data['sliders'] = $this->Common_model->fetch_row_multiple_where($where, 'slider');
        $data['our_partners'] = $this->Common_model->fetch_row_multiple_where($where, 'our_partners');
        $data['featured_properties'] = $this->Common_model->fetch_row_properties(1);
        $data["mission_vision_summary"] = $this->Common_model->fetch_row_single_multiple_where($where, 'mission_vision_summary');
        $data["about_us"] = $this->Common_model->fetch_row_single_multiple_where($where, 'about_us');
        $where = array('is_inner_page_top_section'=>'no','status=' => 'active');
        $data["about_us_statistics"] = $this->Common_model->fetch_row_multiple_where($where, 'about_us_statistics');
        $where = array('status=' => 'active');
        $data["what_we_do_summary"] = $this->Common_model->fetch_row_single_multiple_where($where, 'what_we_do_summary');
        $data["what_we_do_details"] = $this->Common_model->fetch_row_multiple_where($where, 'what_we_do_details');
        $data["why_buy_from_us_summary"] = $this->Common_model->fetch_row_single_multiple_where($where, 'why_buy_from_us_summary');
        $data["why_buy_from_us_details"] = $this->Common_model->fetch_row_multiple_where($where, 'why_buy_from_us_details');
        $data["localities"] = $this->Common_model->fetch_row_multiple_where($where, 'localities');
        
        echo view('web/include/header',$data);
        echo view('web/index',$data);
        echo view('web/include/footer',$data);*/
    }
    
    public function property_search_suggestion()
    {
        $keyword = $this->request->getPost('keyword');

        $data['suggestions'] = $this->Common_model->getPropertySuggestions($keyword);

        return view(
            'web/ajax_property_suggestions',
            $data
        );
    }
    /* Index Page */
    
    //About Us//
    public function about_us()
    {
        $data['page_name'] = 'about_us';
        $where = array('status=' => 'active');
        $data['settings'] = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');      
        $data["about_us"] = $this->Common_model->fetch_row_single_multiple_where($where, 'about_us');
        $where = array('is_inner_page_top_section'=>'yes','status=' => 'active');
        $data["about_us_statistics"] = $this->Common_model->fetch_row_single_multiple_where($where, 'about_us_statistics');
        $where = array('status=' => 'active');
        $data["mission_vision_summary"] = $this->Common_model->fetch_row_single_multiple_where($where, 'mission_vision_summary');
        $where = array('status=' => 'active');
        $data["mission_vision_details"] = $this->Common_model->fetch_row_multiple_where($where, 'mission_vision_details');
        $where = array('is_inner_page_top_section'=>'no','status=' => 'active');
        $data["about_us_statistics_inner"] = $this->Common_model->fetch_row_multiple_where($where, 'about_us_statistics');
        $where = array('status=' => 'active');
        $data["why_buy_from_us_summary"] = $this->Common_model->fetch_row_single_multiple_where($where, 'why_buy_from_us_summary');
        $data["why_buy_from_us_details"] = $this->Common_model->fetch_row_multiple_where($where, 'why_buy_from_us_details');
        
        echo view('web/include/header',$data);
        echo view('web/about_us',$data);
        echo view('web/include/footer',$data);
    }
    //About Us//
    
    //Contact Us//
    public function contact_us()
    {
        $data['page_name'] = 'contact_us';
        $where = array('status=' => 'active');
        $data['settings'] = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');      
        
        $data['captcha_site']=$this->config->captcha_site;
        echo view('web/include/header',$data);
        echo view('web/contact_us',$data);
        echo view('web/include/footer',$data);
    }
    //Contact us//
    
    /* Add Contatc Us */
    public function add_contact_us()
    {
        $name = $this->request->getpost('name');
        $email = $this->request->getpost('email');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
//        $this->success($name);
        $where = array('status=' => 'active');
        $settings = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');
        
        $form_data=array(
            'name'=>$name,
            'email'=>$email,
            'phone'=>$phone,
            'message'=>$message,
            'type'=>'contact_us',
            'created'=>date('Y-m-d H:i:s')
        );

        if($this->Common_model->insert_with_last_id('contact_us',$form_data))
        {    
            // send mail //
            $msg = contact_us_admin_mail($name, $email, $phone, $message, $settings);
            //drmayoukh@gmail.com
            $this->email->setTo($this->config->admin_email, $settings['company_name']);
            $this->email->setFrom($this->config->from_email, $settings['company_name']);
            $this->email->setSubject('Contact Us');
            $this->email->setMailType("html");
            $this->email->setMessage($msg);    
            @$this->email->send();
            ///message to user//////  
            $msg2 = contact_us_user_mail($name, $settings);    
            $this->email->setTo($email);
            $this->email->setFrom($this->config->from_email, $settings['company_name']);
            $this->email->setSubject('Contact Us');
            $this->email->setMailType("html");  
            $this->email->setMessage($msg2);
            $send = @$this->email->send();
            $this->success('Message Send Successfully');    
        }
    }
    /* Add Contatc Us */
    
    //Property Details//
    public function property_details($id)
    {
        $data['page_name'] = 'property_details';
        $where = array('status=' => 'active');
        $data['settings'] = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');      
        
        $data['property'] = $this->Common_model->fetch_row_single_properties($id);
        
        $where = array('property_id'=>$id,'status=' => 'active');
        $data['property_images'] = $this->Common_model->fetch_row_multiple_where($where, 'property_images');
        $data['property_overview_details'] = $this->Common_model->fetch_row_multiple_where($where, 'property_overview_details');
        $data['property_highlights'] = $this->Common_model->fetch_row_multiple_where($where, 'property_highlights');
        $data["property_floor_plans"] = $this->Common_model->fetch_row_property_floor_plans($id);
        $data["property_amenities"] = $this->Common_model->fetch_row_multiple_where($where, 'property_amenities');
        $data["property_locality_features"] = $this->Common_model->fetch_row_property_locality_features($id);
        $data["property_construction_status"] = $this->Common_model->fetch_row_multiple_where($where, 'property_construction_status');
        $data["property_faqs"] = $this->Common_model->fetch_row_multiple_where($where, 'property_faq');
        $data["property_similars"] = $this->Common_model->fetch_row_property_similar($id);
        
        $where = array('property_id'=>$id,'is_details_page'=>'yes','status=' => 'active');
        $data['property_major_points'] = $this->Common_model->fetch_row_multiple_where($where, 'property_major_points');
        //echo '<pre>';
        //print_r($data['property_similars']);
        //die;
        $data['captcha_site']=$this->config->captcha_site;
        echo view('web/include/header',$data);
        echo view('web/property_details',$data);
        echo view('web/include/footer',$data);
    }
    //Property Details//
    
    //All Properties//
    public function property()
    {
        $data['keyword'] = $this->request->getGet('keyword');
        $data['page_name'] = 'property';
        $where = array('status=' => 'active');
        $data['settings'] = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');      
        
        $data["property_types"] = $this->Common_model->fetch_row_multiple_where($where, 'property_type');//
        $data["price_ranges"] = $this->Common_model->fetch_row_multiple_where($where, 'price_range');//
        $data["sale_types"] = $this->Common_model->fetch_row_multiple_where($where, 'sale_type');//
        $data["construction_status"] = $this->Common_model->fetch_row_multiple_where($where, 'construction_status');//
        $data["developer_types"] = $this->Common_model->fetch_row_multiple_where($where, 'developer_type');//
        $data["other_filters"] = $this->Common_model->fetch_row_multiple_where($where, 'other_filters');
        
        $data['captcha_site']=$this->config->captcha_site;
        echo view('web/include/header',$data);
        echo view('web/property',$data);
        echo view('web/include/footer',$data);
    }
    
    public function filter_ajax()
{
    $property_type     = $this->request->getPost('property_type');
    $price_range       = $this->request->getPost('price_range');
    $sale_type         = $this->request->getPost('sale_type');
    $construction      = $this->request->getPost('construction');
    $developer_type    = $this->request->getPost('developer_type');
    $other_filters     = $this->request->getPost('other_filters');
    $sort_by           = $this->request->getPost('sort_by');
    $keyword           = $this->request->getPost('keyword');

    $data['properties'] =
        $this->Common_model
             ->getFilteredProperties(
                    $property_type,
                    $price_range,
                    $sale_type,
                    $construction,
                    $developer_type,
                    $other_filters,
                    $sort_by,
                    $keyword
             );
    return view('web/ajax_property_list',$data);
}
    //All Properties//
    
    //Privacy Policy//
    public function privacy_policy()
    {
        $data['page_name'] = 'privacy_policy';
        $where = array('status=' => 'active');
        $data['settings'] = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');      
        
        $data['captcha_site']=$this->config->captcha_site;
        echo view('web/include/header',$data);
        echo view('web/privacy_policy',$data);
        echo view('web/include/footer',$data);
    }
    //Privacy Policy//
    
    //Terms Of Service//
    public function terms_of_service()
    {
        $data['page_name'] = 'terms_of_service';
        $where = array('status=' => 'active');
        $data['settings'] = $this->Common_model->fetch_row_single_multiple_where($where, 'settings');      
        
        $data['captcha_site']=$this->config->captcha_site;
        echo view('web/include/header',$data);
        echo view('web/terms_of_service',$data);
        echo view('web/include/footer',$data);
    }
    //Terms Of Service//
    
    ///////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////////////////////////
    
    //All Service//
    public function all_service()
    {
        $data['page_name'] = 'all_service';
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        echo view('web/include/header',$data);
        echo view('web/services',$data);
        echo view('web/include/footer',$data);
    }
    //All Service//
    
    //Service Details//
    public function service_details($service_id)
    {
        $data['page_name'] = 'all_service';
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        
        /* Title */
        $where = array('service_id='=>$service_id,'status=' => 'active');
        $data["items"] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_details');
        /* Title */
        
        /* Image */
        $where = array('service_id='=>$service_id,'status=' => 'active');
        $data["image"] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_image');
        /* Image */
        
        /* Video */
        $where = array('service_id='=>$service_id,'status=' => 'active');
        $data["video"] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_video');
        /* Video */
        
        /* Features */
        $where = array('service_id='=>$service_id,'status=' => 'active');
        $data["features"] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_features');
        $data["features_title"] = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_edit_features_title');
        /* Features */
        
        /* Label of Care Segment */
        $where = array('service_id='=>$service_id,'status=' => 'active');
        $data["label_care"] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_label_care');
        $data["label_care_title"] = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_edit_label_care_title');
        /* Label of Care Segment */
        
        /* Benefits */ 
        $where = array('service_id='=>$service_id,'status=' => 'active');
        $data["benefits"] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_benefits');
        $data["benefits_title"] = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_edit_benefits_title');
        /* Benefits */
        
        /* Commitment */ 
        $where = array('service_id='=>$service_id,'status=' => 'active');
        $data["commitment"] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_commitment');
        /* Commitment */
        
        $where = array('id='=>$service_id,'status=' => 'active');
        $data["value"] = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');
        //echo '<pre>';
        //print_r($data['contact_info']);
        //die;
        echo view('web/include/header',$data);
        echo view('web/service_details',$data);
        echo view('web/include/footer',$data);
    }
    //Service Details//
    
    //Projects//
    public function projects()
    {
        $data['page_name'] = 'projects';
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        
        $data['projects'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_details_projects');
        
        echo view('web/include/header',$data);
        echo view('web/projects',$data);
        echo view('web/include/footer',$data);
    }
    
    public function fetch_project()
    {
        $service_id = $this->request->getpost('service_id');
        
        if($service_id=='all')
        {
            $where = array('status'=>'active');
        }
        else
        {
            $where = array('service_id'=>$service_id,'status'=>'active');
        }
        $check = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_details_projects');
        $str="";
        if(!empty($check))
        {
            foreach ($check as $p) 
            {
                $str.='<figure class="card '.$p['service_id'].'">';
                    $str.='<div class="container-4">';
                        $str.='<img src="'.base_url().$p['image'].'" alt="Avatar" class="image-4" style="width:100%">';
                        $str.='<div class="middle-4">';
                            $str.='<div class="text-4"><a href="'.base_url().'project_details/'.$p['id'].'">View Details</a></div>';
                        $str.='</div>';
                    $str.='</div>';
                $str.='</figure>';
            }
        }
        echo $str;
    }
    //Projects//
    
    //Project Details//
    public function project_details($id)
    {
        $data['page_name'] = 'projects';
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        
        $where = array('id'=>$id,'status=' => 'active');
        $data['project_details'] = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_details_projects');
        $where = array('project_id'=>$id,'status=' => 'active');
        $data['images'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_image_projects');
        $data['videos'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_video_projects');
        $data['key_features'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service_details_projects_key_features');
        
        echo view('web/include/header',$data);
        echo view('web/project_details',$data);
        echo view('web/include/footer',$data);
    }
    //Project Details//
    
    //Price Calculator//
    public function price_calculator($service_id)
    {
        $data['page_name'] = 'price_calculator';
        $data['service_id'] = $service_id;
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        $where = array('id'=>$service_id,'status=' => 'active');
        $data['single_service'] = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');
        $data['captcha_site']=$this->config->captcha_site;
        echo view('web/include/header',$data);
        echo view('web/price_calculator',$data);
        echo view('web/include/footer',$data);
    }
    //Price Calculator//
    
    //Calculate//
    public function calculate_data_bc()
    {
        $service_id = $this->request->getpost('service_id');
        $nf_bc = $this->request->getpost('nf_bc');
        $structure_length_bc = $this->request->getpost('structure_length_bc');
        $structure_breadth_bc = $this->request->getpost('structure_breadth_bc');
        
        $name = $this->request->getpost('name');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
        
        if($nf_bc==1)
        {
            $type_code = 'nf_equals_1';
            $where = array('service_id'=>$service_id,'type_code'=>$type_code,'status'=>'active');
            $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        }
        if($nf_bc>1)
        {
            $type_code = 'nf_greater_1';
            $where = array('service_id'=>$service_id,'type_code'=>$type_code,'status'=>'active');
            $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        }
        
        if(empty($check))
        {
            $this->error("Something went wrong");
        }
        
        $lowest_range = $nf_bc*$structure_length_bc*$structure_breadth_bc*$check['lowest_value'];
        $highest_range = $nf_bc*$structure_length_bc*$structure_breadth_bc*$check['highest_value'];
        
        $form_data = array(
            'service_id'=>$service_id,
            'nf'=>$nf_bc,
            'length'=>$structure_length_bc,
            'breadth'=>$structure_breadth_bc,
            'lowest_range'=>$lowest_range,
            'highest_range'=>$highest_range,
            'name'=>$name,
            'phone'=>$phone,
            'message'=>$message,
            'created'=>date('Y-m-d H:i:s'),
        );
        $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);
        if($insert_id)
        {
            $where = array('id'=>$service_id);
            $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');
            
            $nf = $nf_bc;
            $bedroom_hallroon_no = '';
            $length = $structure_length_bc;
            $breadth = $structure_breadth_bc;
            $total_area = '';
            $no_boreholes = '';
            
            // send mail //
            $msg = price_calculator_admin_mail($service_id,$service['name'],$name, $phone, $message, $nf,$bedroom_hallroon_no,$length,$breadth,$total_area,$no_boreholes,$lowest_range,$highest_range);
            $this->email->setTo($this->config->admin_email, 'Griha Construction');
            $this->email->setFrom($this->config->from_email, 'Griha Construction');
            $this->email->setSubject('Service Lead - '.$service['name']);
            $this->email->setMailType("html");
            $this->email->setMessage($msg);    
            @$this->email->send();
            
            $this->success($insert_id);
        }
    }
    
    public function calculate_data_id()
    {
        $service_id = $this->request->getpost('service_id');
        $bedroom_hallroon_no = $this->request->getpost('bedroom_hallroon_no');
        $length_id = $this->request->getpost('length_id');
        $breadth_id = $this->request->getpost('breadth_id');
        $nature_work = $this->request->getpost('nature_work');
        
        $name = $this->request->getpost('name');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
        
        $where = array('service_id'=>$service_id,'id'=>$nature_work,'status'=>'active');
        $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        if(!empty($check))
        {
            $lowest_range = $bedroom_hallroon_no*$length_id*$breadth_id*$check['lowest_value'];
            $highest_range = $bedroom_hallroon_no*$length_id*$breadth_id*$check['highest_value'];
            $form_data = array(
                'service_id'=>$service_id,
                'bedroom_hallroon_no'=>$bedroom_hallroon_no,
                'length'=>$length_id,
                'breadth'=>$breadth_id,
                'lowest_range'=>$lowest_range,
                'highest_range'=>$highest_range,
                'name'=>$name,
                'phone'=>$phone,
                'message'=>$message,
                'created'=>date('Y-m-d H:i:s'),
            );
            $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);
            if($insert_id)
            {
                $where = array('id'=>$service_id);
                $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');

                $nf = '';
                $bedroom_hallroon_no = $bedroom_hallroon_no;
                $length = $length_id;
                $breadth = $breadth_id;
                $total_area = '';
                $no_boreholes = '';

                // send mail //
                $msg = price_calculator_admin_mail($service_id,$service['name'],$name, $phone, $message, $nf,$bedroom_hallroon_no,$length,$breadth,$total_area,$no_boreholes,$lowest_range,$highest_range);
                $this->email->setTo($this->config->admin_email, 'Griha Construction');
                $this->email->setFrom($this->config->from_email, 'Griha Construction');
                $this->email->setSubject('Service Lead - '.$service['name']);
                $this->email->setMailType("html");
                $this->email->setMessage($msg);    
                @$this->email->send();
                $this->success($insert_id);
            }
        }
        else
        {
            $this->error("No data found");
        }
    }
    
    public function calculate_data_asd()
    {
        $service_id = $this->request->getpost('service_id');
        $nf_asd = $this->request->getpost('nf_asd');
        $length_asd = $this->request->getpost('length_asd');
        $breadth_asd = $this->request->getpost('breadth_asd');
        
        $name = $this->request->getpost('name');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
        
        $where = array('service_id'=>$service_id,'status'=>'active');
        $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        if(!empty($check))
        {
            $lowest_range = $nf_asd*$length_asd*$breadth_asd*$check['lowest_value'];
            $highest_range = $nf_asd*$length_asd*$breadth_asd*$check['highest_value'];
            $form_data = array(
                'service_id'=>$service_id,
                'nf'=>$nf_asd,
                'length'=>$length_asd,
                'breadth'=>$breadth_asd,
                'lowest_range'=>$lowest_range,
                'highest_range'=>$highest_range,
                'name'=>$name,
                'phone'=>$phone,
                'message'=>$message,
                'created'=>date('Y-m-d H:i:s'),
            );
            $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);            $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);
            if($insert_id)
            {
                $where = array('id'=>$service_id);
                $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');

                $nf = $nf_asd;
                $bedroom_hallroon_no = '';
                $length = $length_asd;
                $breadth = $breadth_asd;
                $total_area = '';
                $no_boreholes = '';

                // send mail //
                $msg = price_calculator_admin_mail($service_id,$service['name'],$name, $phone, $message, $nf,$bedroom_hallroon_no,$length,$breadth,$total_area,$no_boreholes,$lowest_range,$highest_range);
                $this->email->setTo($this->config->admin_email, 'Griha Construction');
                $this->email->setFrom($this->config->from_email, 'Griha Construction');
                $this->email->setSubject('Service Lead - '.$service['name']);
                $this->email->setMailType("html");
                $this->email->setMessage($msg);    
                @$this->email->send();
                
                $this->success($insert_id);
            }
        }
        else
        {
            $this->error("No data found");
        }
    }
    
    public function calculate_data_bp()
    {
        $service_id = $this->request->getpost('service_id');
        $nf_bp = $this->request->getpost('nf_bp');
        $length_bp = $this->request->getpost('length_bp');
        $breadth_bp = $this->request->getpost('breadth_bp');
        
        $name = $this->request->getpost('name');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
        
        $where = array('service_id'=>$service_id,'status'=>'active');
        $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        if(!empty($check))
        {
            $lowest_range = ($nf_bp*$length_bp*$breadth_bp*$check['tax'])+$check['lowest_value'];
            $highest_range = ($nf_bp*$length_bp*$breadth_bp*$check['tax'])+$check['highest_value'];
            $form_data = array(
                'service_id'=>$service_id,
                'nf'=>$nf_bp,
                'length'=>$length_bp,
                'breadth'=>$breadth_bp,
                'lowest_range'=>$lowest_range,
                'highest_range'=>$highest_range,
                'name'=>$name,
                'phone'=>$phone,
                'message'=>$message,
                'created'=>date('Y-m-d H:i:s'),
            );
            $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);
            if($insert_id)
            {
                $where = array('id'=>$service_id);
                $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');

                $nf = $nf_bp;
                $bedroom_hallroon_no = '';
                $length = $length_bp;
                $breadth = $breadth_bp;
                $total_area = '';
                $no_boreholes = '';

                // send mail //
                $msg = price_calculator_admin_mail($service_id,$service['name'],$name, $phone, $message, $nf,$bedroom_hallroon_no,$length,$breadth,$total_area,$no_boreholes,$lowest_range,$highest_range);
                $this->email->setTo($this->config->admin_email, 'Griha Construction');
                $this->email->setFrom($this->config->from_email, 'Griha Construction');
                $this->email->setSubject('Service Lead - '.$service['name']);
                $this->email->setMailType("html");
                $this->email->setMessage($msg);    
                @$this->email->send();
                
                $this->success($insert_id);
            }
        }
        else
        {
            $this->error("No data found");
        }
    }
    
    public function calculate_data_si()
    {
        $service_id = $this->request->getpost('service_id');
        $total_area_si = $this->request->getpost('total_area_si');
        $no_boreholes_si = $this->request->getpost('no_boreholes_si');
        
        $name = $this->request->getpost('name');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
        
        $where = array('service_id'=>$service_id,'status'=>'active');
        $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        if(!empty($check))
        {
            $lowest_range = $total_area_si*$no_boreholes_si*$check['lowest_value'];
            $highest_range = $total_area_si*$no_boreholes_si*$check['highest_value'];
            $form_data = array(
                'service_id'=>$service_id,
                'total_area'=>$total_area_si,
                'no_boreholes'=>$no_boreholes_si,
                'lowest_range'=>$lowest_range,
                'highest_range'=>$highest_range,
                'name'=>$name,
                'phone'=>$phone,
                'message'=>$message,
                'created'=>date('Y-m-d H:i:s'),
            );
            $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);
            if($insert_id)
            {
                $where = array('id'=>$service_id);
                $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');

                $nf = '';
                $bedroom_hallroon_no = '';
                $length = '';
                $breadth = '';
                $total_area = $total_area_si;
                $no_boreholes = $no_boreholes_si;

                // send mail //
                $msg = price_calculator_admin_mail($service_id,$service['name'],$name, $phone, $message, $nf,$bedroom_hallroon_no,$length,$breadth,$total_area,$no_boreholes,$lowest_range,$highest_range);
                $this->email->setTo($this->config->admin_email, 'Griha Construction');
                $this->email->setFrom($this->config->from_email, 'Griha Construction');
                $this->email->setSubject('Service Lead - '.$service['name']);
                $this->email->setMailType("html");
                $this->email->setMessage($msg);    
                @$this->email->send();
                
                $this->success($insert_id);
            }
        }
        else
        {
            $this->error("No data found");
        }
    }
    
    public function calculate_data_sw()
    {
        $service_id = $this->request->getpost('service_id');
        $total_area_sw = $this->request->getpost('total_area_sw');
        
        $name = $this->request->getpost('name');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
        
        $where = array('service_id'=>$service_id,'status'=>'active');
        $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        if(!empty($check))
        {
            $lowest_range = $total_area_sw*$check['lowest_value'];
            $highest_range = $total_area_sw*$check['highest_value'];
            $form_data = array(
                'service_id'=>$service_id,
                'total_area'=>$total_area_sw,
                'lowest_range'=>$lowest_range,
                'highest_range'=>$highest_range,
                'name'=>$name,
                'phone'=>$phone,
                'message'=>$message,
                'created'=>date('Y-m-d H:i:s'),
            );
            $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);
            if($insert_id)
            {
                $where = array('id'=>$service_id);
                $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');

                $nf = '';
                $bedroom_hallroon_no = '';
                $length = '';
                $breadth = '';
                $total_area = $total_area_sw;
                $no_boreholes = '';

                // send mail //
                $msg = price_calculator_admin_mail($service_id,$service['name'],$name, $phone, $message, $nf,$bedroom_hallroon_no,$length,$breadth,$total_area,$no_boreholes,$lowest_range,$highest_range);
                $this->email->setTo($this->config->admin_email, 'Griha Construction');
                $this->email->setFrom($this->config->from_email, 'Griha Construction');
                $this->email->setSubject('Service Lead - '.$service['name']);
                $this->email->setMailType("html");
                $this->email->setMessage($msg);    
                @$this->email->send();
                
                $this->success($insert_id);
            }
        }
        else
        {
            $this->error("No data found");
        }
    }
    
    public function calculate_data_bp_only()
    {
        $service_id = $this->request->getpost('service_id');
        $nf_bp_only = $this->request->getpost('nf_bp_only');
        $length_bp_only = $this->request->getpost('length_bp_only');
        $breadth_bp_only = $this->request->getpost('breadth_bp_only');
        
        $name = $this->request->getpost('name');
        $phone = $this->request->getpost('phone');
        $message = $this->request->getpost('message');
        
        if($nf_bp_only<=3)
        {
            $type_code = 'floor_less_equal_3';
            $where = array('service_id'=>$service_id,'type_code'=>$type_code,'status'=>'active');
            $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        }
        if($nf_bp_only>1)
        {
            $type_code = 'floor_greater_3';
            $where = array('service_id'=>$service_id,'type_code'=>$type_code,'status'=>'active');
            $check = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service_pc');
        }
        
        if(empty($check))
        {
            $this->error("Something went wrong");
        }
        
        $lowest_range = $nf_bp_only*$length_bp_only*$breadth_bp_only*$check['lowest_value'];
        $highest_range = $nf_bp_only*$length_bp_only*$breadth_bp_only*$check['highest_value'];
        
        $form_data = array(
            'service_id'=>$service_id,
            'nf'=>$nf_bp_only,
            'length'=>$length_bp_only,
            'breadth'=>$breadth_bp_only,
            'lowest_range'=>$lowest_range,
            'highest_range'=>$highest_range,
            'name'=>$name,
            'phone'=>$phone,
            'message'=>$message,
            'created'=>date('Y-m-d H:i:s'),
        );
        $insert_id = $this->Common_model->insert_with_last_id('service_lead', $form_data);
        if($insert_id)
        {
            $where = array('id'=>$service_id);
            $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');

            $nf = $nf_bp_only;
            $bedroom_hallroon_no = '';
            $length = $length_bp_only;
            $breadth = $breadth_bp_only;
            $total_area = '';
            $no_boreholes = '';

            // send mail //
            $msg = price_calculator_admin_mail($service_id,$service['name'],$name, $phone, $message, $nf,$bedroom_hallroon_no,$length,$breadth,$total_area,$no_boreholes,$lowest_range,$highest_range);
            $this->email->setTo($this->config->admin_email, 'Griha Construction');
            $this->email->setFrom($this->config->from_email, 'Griha Construction');
            $this->email->setSubject('Service Lead - '.$service['name']);
            $this->email->setMailType("html");
            $this->email->setMessage($msg);    
            @$this->email->send();
                
            $this->success($insert_id);
        }
    }
    //Calcualte//
    
    //Calculate Result//
    public function calculated_result($id)
    {
        $data['page_name'] = 'calculated_result';
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        $where = array('id'=>$id,'status=' => 'active');
        $data['service_lead'] = $this->Common_model->fetch_row_single_multiple_where($where, 'service_lead');
        echo view('web/include/header',$data);
        echo view('web/calculate_result',$data);
        echo view('web/include/footer',$data);
    }
    //calculate result//
    
    //Client Review//
    public function clients_review()
    {
        $data['page_name'] = 'clients_review';
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        $data['testimonials'] = $this->Common_model->fetch_row_multiple_where($where, 'testimonials');
        echo view('web/include/header',$data);
        echo view('web/clients_review',$data);
        echo view('web/include/footer',$data);
    }
    //Client Review//
    
    public function quick_enquiry()
    {
        $data['page_name'] = 'quick_enquiry';
        $where = array('status=' => 'active');
        $data['our_all_service'] = $this->Common_model->fetch_row_multiple_where($where, 'our_all_service');
        $data['contact_info'] = $this->Common_model->fetch_row_single_multiple_where($where, 'contact_information');
        $data['captcha_site']=$this->config->captcha_site;
        echo view('web/include/header',$data);
        echo view('web/quick_enquiry',$data);
        echo view('web/include/footer',$data);
    }
    
    public function add_quick_enquiry()
    {
        $name = $this->request->getpost('name');
        $email = $this->request->getpost('email');
        $phone = $this->request->getpost('phone');
        $service_id = $this->request->getpost('service_id');
        $approx_start_time = $this->request->getpost('approx_start_time');
        
        $where = array('id'=>$service_id);
        $service = $this->Common_model->fetch_row_single_multiple_where($where, 'our_all_service');
        
        $form_data=array(
            'name'=>$name,
            'email'=>$email,
            'phone'=>$phone,
            'service_id'=>$service_id,
            'approx_start_time'=>$approx_start_time,
            'created'=>date('Y-m-d H:i:s')
        );
        
        if($this->Common_model->insert_with_last_id('quick_enquiry',$form_data))
        {    
            // send mail //
            $msg = quick_enquiry_admin_mail($name, $email, $phone, $service['name'],$approx_start_time);
            //drmayoukh@gmail.com
            $this->email->setTo($this->config->admin_email, 'Griha Construction');
            $this->email->setFrom($this->config->from_email, 'Griha Construction');
            $this->email->setSubject('Quick Enquiry');
            $this->email->setMailType("html");
            $this->email->setMessage($msg);    
            @$this->email->send();
            ///message to user//////  
            $msg2 = contact_us_user_mail($name);    
            $this->email->setTo($email);
            $this->email->setFrom($this->config->from_email, 'Griha Construction');
            $this->email->setSubject('Quick Enquiry');
            $this->email->setMailType("html");  
            $this->email->setMessage($msg2);
            $send = @$this->email->send();
            $this->success('Message Send Successfully'); 
            $this->success('Enquiry Send Successfully');    
        }
    }
    
    public function test_email_template()
    {
        echo view('web/newEmptyPHP');
    }
    
    function success($data) {
        die(json_encode(array(
            "status" => "success",
            "data" => $data,
        ), JSON_PRETTY_PRINT));
    }

    function error($data) {
        die(json_encode(array(
            "status" => "failed",
            "data" => $data,
        ), JSON_PRETTY_PRINT));
    }
}
