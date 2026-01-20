<?php

use ToadCore\ToadFields;
use ToadCore\ToadOptionImportClass;
use ToadCore\ToadOptionsFields;
use ToadCore\ToadDB;


// 注册表单
function registration_form( $username, $password, $email, $website, $purpose_type,$nickname, $bio ) {
    
    
    $store_type_db=new ToadDB('user_type');
    $type_result=$store_type_db->return_rows([],false);
    
    // 隐藏的类型
    $hide_arr=['others'];
    
    
    $option_html='';
    foreach ($type_result['data'] as $v)
    {   
        if(!in_array($v['type'],$hide_arr))
        {
            $option_html.='<option value='.$v['type'].'>'.$v['type'].'</option>';
        }
        
    }
    
    
 
    echo '
    <link rel="stylesheet" type="text/css" href="/wp-content/plugins/toads-builder/assets/css/login-and-registration.css">
    <form action="' . $_SERVER['REQUEST_URI'] . '" method="post" class="register-part" >
    <div>
    <label for="username">Username <strong>*</strong></label>
    <input type="text" name="username" value="' . ( isset( $_POST['username'] ) ? $username : null ) . '">
    </div>
 
    <div>
    <label for="password">Password <strong>*</strong></label>
    <input type="password" name="password" value="' . ( isset( $_POST['password'] ) ? $password : null ) . '">
    </div>
 
    <div>
    <label for="email">Email <strong>*</strong></label>
    <input type="text" name="email" value="' . ( isset( $_POST['email']) ? $email : null ) . '">
    </div>
   
    
   
   <div>
    <label for="website">Your type</label>
    <select name="purpose_type" value="' . ( isset( $_POST['purpose_type']) ? $purpose_type : null ) . '">
    '.$option_html.'
    </select>
    </div>
 
    <div>
    <label for="website">Website</label>
    <input type="text" name="website" value="' . ( isset( $_POST['website']) ? $website : null ) . '">
    </div>

    <div>
    <label for="nickname">Nickname</label>
    <input type="text" name="nickname" value="' . ( isset( $_POST['nickname']) ? $nickname : null ) . '">
    </div>
 
    <div>
    <label for="bio">About / Bio</label>
    <textarea name="bio">' . ( isset( $_POST['bio']) ? $bio : null ) . '</textarea>
    </div>
    <input type="submit" name="submit" value="Register"/>
    </form>
    ';
}

// 注册验证
function registration_validation( $username, $password, $email, $website, $purpose_type, $nickname, $bio )  {
    
 
 global $reg_errors;
$reg_errors = new WP_Error;

if ( empty( $username ) || empty( $password ) || empty( $email ) ) {
    $reg_errors->add('field', 'Required form field is missing');
}

if ( 4 > strlen( $username ) ) {
    $reg_errors->add( 'username_length', 'Username too short. At least 4 characters is required' );
}


if ( username_exists( $username ) ){
     $reg_errors->add('user_name', 'Sorry, that username already exists!');
}
   
   
if ( ! validate_username( $username ) ) {
    $reg_errors->add( 'username_invalid', 'Sorry, the username you entered is not valid' );
}


if ( 5 > strlen( $password ) ) {
        $reg_errors->add( 'password', 'Password length must be greater than 5' );
}

if ( !is_email( $email ) ) {
    $reg_errors->add( 'email_invalid', 'Email is not valid' );
}
   
if ( email_exists( $email ) ) {
    $reg_errors->add( 'email', 'Email Already in use' );
}

if ( ! empty( $website ) ) {
    if ( ! filter_var( $website, FILTER_VALIDATE_URL ) ) {
        $reg_errors->add( 'website', 'Website is not a valid URL' );
    }
}

if ( is_wp_error( $reg_errors ) ) {
 
    foreach ( $reg_errors->get_error_messages() as $error ) {
 
        echo '<div>';
        echo '<strong>ERROR</strong>:';
        echo $error . '<br/>';
        echo '</div>';
 
    }
 
}
    
}


// 添加用户
function complete_registration() {
    global $reg_errors, $username, $password, $email, $website,$purpose_type, $nickname, $bio;
    if ( 1 > count( $reg_errors->get_error_messages() ) ) {
        $userdata = array(
        'user_login'    =>   $username,
        'user_email'    =>   $email,
        'user_pass'     =>   $password,
        'user_url'      =>   $website,
        'nickname'      =>   $nickname,
        );
        $user_id = wp_insert_user( $userdata );
        
        $user_db=new ToadDB('users','wp_');
        $data=['purpose_type'=>$purpose_type,'purpose_msg'=>$bio];
        $where=['ID'=>$user_id];
        $update_result=$user_db->update($data,$where);
        //  var_dump($purpose_type);
        // var_dump($update_result);
        
        echo 'Registration complete. Goto <a href="' . get_site_url() . '/wp-login.php">login page</a>.';   
    }
}


// 注册函数
function custom_registration_function() {
    if ( isset($_POST['submit'] ) ) {
        registration_validation(
        $_POST['username'],
        $_POST['password'],
        $_POST['email'],
        $_POST['website'],
        $_POST['purpose_type'],
        $_POST['nickname'],
        $_POST['bio']
        );
 
        // sanitize user form input
        global $username, $password, $email, $website,$purpose_type, $nickname, $bio;
        $username   =   sanitize_user( $_POST['username'] );
        $password   =   esc_attr( $_POST['password'] );
        $email      =   sanitize_email( $_POST['email'] );
        $website    =   esc_url( $_POST['website'] );
        $purpose_type   =   sanitize_text_field( $_POST['purpose_type'] );
        $nickname   =   sanitize_text_field( $_POST['nickname'] );
        $bio        =   esc_textarea( $_POST['bio'] );
 
        // call @function complete_registration to create the user
        // only when no WP_error is found
        complete_registration(
        $username,
        $password,
        $email,
        $website,
        $purpose_type,
        $nickname,
        $bio
        );
    }
 
    registration_form(
        $username,
        $password,
        $email,
        $website,
        $purpose_type,
        $nickname,
        $bio
        );
}

// 注册段代码

// Register a new shortcode: [cr_custom_registration]
add_shortcode( 'cr_custom_registration', 'custom_registration_shortcode' );
 
// The callback function that will replace [book]
function custom_registration_shortcode() {
    ob_start();
    custom_registration_function();
    return ob_get_clean();
}

// [cr_custom_registration]
// 一般方法调用custom_registration_function(); 