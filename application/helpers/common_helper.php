<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
* CodeIgniter
*
* An open source application development framework for PHP 5.1.6 or newer
*
* @package		CodeIgniter
* @author		ExpressionEngine Dev Team
* @copyright	Copyright (c) 2008 - 2011, EllisLab, Inc.
* @license		http://codeigniter.com/user_guide/license.html
* @link		http://codeigniter.com
* @since		Version 1.0
* @filesource
*/

if ( ! function_exists('slugify'))
{
    function slugify($text) {
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        //$text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        return 'n-a';
        return $text;
    }
}

if ( ! function_exists('format_amount'))
{
	function format_amount($amount) {
		return rtrim(rtrim(number_format($amount, 2, '.', ''), '0'), '.');
	}
}


function root_domain($urlOrHost)
{
    // If it's just a host (admin.example.com), make it a URL for parse_url
    $url = (strpos($urlOrHost, '://') === false) ? "http://{$urlOrHost}" : $urlOrHost;

    $host = strtolower(parse_url($url, PHP_URL_HOST) ?? '');
    if ($host === '' || $host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP)) {
        return $host;
    }

    $parts = explode('.', $host);
    if (count($parts) <= 2) return $host;

    // Handle some common “double” TLDs (add more if you need)
    $twoLevelTlds = [
        'co.uk','org.uk','ac.uk','gov.uk',
        'com.au','net.au','org.au',
        'co.in'
    ];

    $last2 = implode('.', array_slice($parts, -2)); // example: co.uk OR example.com
    if (in_array($last2, $twoLevelTlds, true) && count($parts) >= 3) {
        return implode('.', array_slice($parts, -3)); // example.co.uk
    }

    return $last2; // example.com
}


if (!function_exists('cal_dis_array')) {
    function cal_dis_array($original_price, $discounted_price) {
        if ($original_price <= 0) {
            return 0;
        }
		$discount=$discount_percentage_final=0;
        $discount = $original_price - $discounted_price;
        $discount_percentage = ($discount / $original_price) * 100;
        $discount_percentage_final= round($discount_percentage, 2);
		$dis_array = array(
			'discount_amt' => $discount,
			'discount_per' => $discount_percentage_final,
		);
		return $dis_array;
    }
}

if (!function_exists('image_url')) {
	function image_url()
	{
		return 'https://rajasthanherbal.com/';
	}
}

if (!function_exists('capitalize')) {
    function capitalize($text) {
        $words = preg_split('/\s+/', $text);
        $capitalizedWords = array();
        foreach ($words as $word) {
            $capitalizedWords[] = ucfirst($word);
        }
        $capitalizedText = implode(' ', $capitalizedWords);
        return $capitalizedText;
    }
}

if (!function_exists('get_yt_thumbnail')) {
    function get_yt_thumbnail($url) {
        $value = explode("v=", $url);
        $videoId = $value[1];
        $thumbnail = "https://img.youtube.com/vi/" . $videoId . "/hqdefault.jpg";
        
        $headers = get_headers($thumbnail);
        if (strpos($headers[0], '200') !== false) {
            return $thumbnail;
        } else {
            return base_url() . 'assets/icon/default_yt.jpg';
        }
    }
}

if (!function_exists('get_stock_qty')) {
    function get_stock_qty($product_id) {
        $CI =& get_instance();

        $query = $CI->db->select('is_stock')
            ->from('products')
            ->where('id', $product_id)
            ->get();
        
        if ($query->num_rows() > 0) {
			if($query->row()->is_stock == 0){
				return 100000;
			} else {
				return 100000;
			}
        }
    }
}

if ( ! function_exists('get_video_extension'))
{
    // Checks if a video is youtube, vimeo or any other
    function get_video_extension($url) {
        if (strpos($url, '.mp4') > 0) {
            return 'mp4';
        } elseif (strpos($url, '.webm') > 0) {
            return 'webm';
        } else {
            return 'unknown';
        }
    }
}

if ( ! function_exists('ellipsis'))
{
    // Checks if a video is youtube, vimeo or any other
    function ellipsis($long_string, $max_character = 30) {
        $short_string = strlen($long_string) > $max_character ? substr($long_string, 0, $max_character)."..." : $long_string;
        return $short_string;
    }
}

// Human readable time
if ( ! function_exists('readable_time_for_humans')){
    function readable_time_for_humans($duration) {
        if ($duration) {
            $duration_array = explode(':', $duration);
            $hour   = $duration_array[0];
            $minute = $duration_array[1];
            $second = $duration_array[2];
            if ($hour > 0) {
                $duration = $hour.' '.get_phrase('hr').' '.$minute.' '.get_phrase('min');
            }elseif ($minute > 0) {
                if ($second > 0) {
                    $duration = ($minute+1).' '.get_phrase('min');
                }else{
                    $duration = $minute.' '.get_phrase('min');
                }
            }elseif ($second > 0){
                $duration = $second.' '.get_phrase('sec');
            }else {
                $duration = '00:00';
            }
        }else {
            $duration = '00:00';
        }
        return $duration;
    }
}

if ( ! function_exists('trimmer'))
{
    function trimmer($text) {
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        return 'n-a';
        return $text;
    }
}

// RANDOM NUMBER GENERATOR FOR ELSEWHERE
if (! function_exists('random')) {
  function random($length_of_string) {
    // String of all alphanumeric character
    $str_result = '0123456789';

    // Shufle the $str_result and returns substring
    // of specified length
    return substr(str_shuffle($str_result), 0, $length_of_string);
  }
}

//generate unique id
if (!function_exists('generate_unique_id')) {
	function generate_unique_id()
	{
		$id = uniqid("", TRUE);
		return str_replace(".", "-", $id);
	}
}

//generate short unique id
if (!function_exists('generate_short_unique_id')) {
	function generate_short_unique_id()
	{
		$id = uniqid("", TRUE);
		return str_replace(".", "-", $id);
	}
}

//generate order number
if (!function_exists('generate_transaction_number')) {
	function generate_transaction_number()
	{
		$transaction_number = uniqid("", TRUE);
		return str_replace(".", "-", $transaction_number);
	}
}


if ( ! function_exists('get_phrase'))
{
    function get_phrase($phrase = '') {
        $key = strtolower(preg_replace('/\s+/', '_', $phrase));
        $langArray[$key] = ucwords(str_replace('_', ' ', $key));
        return $langArray[$key];
    }
}


	if(!function_exists('get_ref_no')){
		function get_ref_no()
		{
        	 
		$ci =& get_instance();
		return $ci->crud_model->get_ref_no();
	
		}
	}	




if (!function_exists('get_time_difference')) {
 function get_time_difference($timestamp){  
  date_default_timezone_set("Asia/Kolkata");         
  $time_ago        = strtotime($timestamp);
  $current_time    = time();
  $time_difference = $current_time - $time_ago;
  $seconds         = $time_difference;
  
  $minutes = round($seconds / 60); // value 60 is seconds  
  $hours   = round($seconds / 3600); //value 3600 is 60 minutes * 60 sec  
  $days    = round($seconds / 86400); //86400 = 24 * 60 * 60;  
  $weeks   = round($seconds / 604800); // 7*24*60*60;  
  $months  = round($seconds / 2629440); //((365+365+365+365+366)/5/12)*24*60*60  
  $years   = round($seconds / 31553280); //(365+365+365+365+366)/5 * 24 * 60 * 60
                
  if ($seconds <= 60){
    return "Just Now";
  } else if ($minutes <= 60){
    if ($minutes == 1){
      return "one minute ago";
    } else {
      return "$minutes minutes ago";
    }

  } else if ($hours <= 24){
    if ($hours == 1){
      return "an hour ago";
    } else {
      return "$hours hrs ago";
    }
  } else if ($days <= 7){
    if ($days == 1){
      return "yesterday";
    } else {
      return "$days days ago";
    }
  } else if ($weeks <= 4.3){
    if ($weeks == 1){
      return "a week ago";
    } else {
      return "$weeks weeks ago";
    }
  } else if ($months <= 12){
    if ($months == 1){
      return "a month ago";
    } else {
      return "$months months ago";
    }
  } else {    
    if ($years == 1){
      return "one year ago";
    } else {
      return "$years years ago";
    }
  }
}

 
}


if (!function_exists('initials')) {
 function initials($name){  
     $name=strtoupper($name);
    //prefixes that needs to be removed from the name
    $remove = ['.', 'MRS', 'MISS', 'MS', 'MASTER', 'DR', 'MR'];
    $nameWithoutPrefix=str_replace($remove," ",$name);

  $words = explode(" ", $nameWithoutPrefix);

//this will give you the first word of the $words array , which is the first name
 $firtsName = reset($words); 

//this will give you the last word of the $words array , which is the last name
 $lastName  = end($words);

 $f1= substr($firtsName,0,1); // this will echo the first letter of your first name
 $f2= substr($lastName ,0,1); // this will echo the first letter of your last name
 
 return $f1.$f2;
 }
}



	if(!function_exists('get_unread_pending_approval')){
		function get_unread_pending_approval()
		{
        	 
		$ci =& get_instance();
		return $ci->crud_model->get_unread_pending_approval();
	
		}
	}	
	
	

if (!function_exists('rupees_word')) {
function rupees_word($number) {
    $number = abs($number);
    $no = round($number);
    $decimal = round($number - ($no = floor($number)), 2) * 100;    
    $digits_length = strlen($no);    
    $i = 0;
    $str = array();
    $words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety');
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;            
            $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
        } else {
            $str [] = null;
        }  
    }
    
    $Rupees = implode(' ', array_reverse($str));
    if($decimal<20){ $paise = ($decimal) ? "And  " . ($words[$decimal - $decimal]) ." " .($words[$decimal])." Paise" : '';  }
    else{  $paise = ($decimal) ? "And  " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])." Paise" : '';   }
    return ($Rupees ? 'Rupees ' . $Rupees : '') . $paise . " Only";
}
} 
  
if (!function_exists('admin_url')) {
	function admin_url()
	{
		return base_url() . "admin/";
	}
}
  
if (!function_exists('store_url')) {
	function store_url()
	{
		return base_url() . "store/";
	}
}

if (!function_exists('prod_image_url')) {
	function prod_image_url()
	{
		return base_url() . "assets/images/products/";
	}
}

if (!function_exists('cat_image_url')) {
	function cat_image_url()
	{
		return base_url() . "assets/images/category/";
	}
}

if (!function_exists('blog_image_url')) {
	function blog_image_url()
	{
		return base_url() . "assets/images/blog/";
	}
}


if (!function_exists('currentUrl')) {
function currentUrl( $trim_query_string = false ) {
    $pageURL = (isset( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] == 'on') ? "https://" : "https://";
    $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    if( ! $trim_query_string ) {
        return $pageURL;
    } else {
        $url = explode( '?', $pageURL );
        return $url[0];
    }
}
}

if (!function_exists('canonicalUrl')) {
    function canonicalUrl($trim_query_string = false) {
        // Get the current protocol (http or https)
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';

        // Get the current domain name
        $domain = $_SERVER['HTTP_HOST'];

        // Get the current URI
        $uri = $_SERVER['REQUEST_URI'];

        // Construct the canonical URL
        $canonicalUrl = $protocol . $domain . $uri;

        // Optionally, trim query strings
        if ($trim_query_string) {
            $canonicalUrl = strtok($canonicalUrl, '?');
        }

        // Output the canonical URL
        return $canonicalUrl;
    }
}


if ( ! function_exists('getExtension'))
{
    function getExtension($str) {
         $i = strrpos($str, ".");
        if (!$i) {
            return "";
        }
        
        $l   = strlen($str) - $i;
        $ext = substr($str, $i + 1, $l);
        return $ext;
    }
}


if (!function_exists('main_url')) {
	function main_url()
	{
		return "https://rajasthanherbal.com/";
	}
}

if (!function_exists('getDatesFromRange')) {
function getDatesFromRange($start, $end, $format = 'Y-m-d') { 
      
    // Declare an empty array 
    $array = array(); 
      
    // Variable that store the date interval 
    // of period 1 day 
    $interval = new DateInterval('P1D'); 
  
    $realEnd = new DateTime($end); 
    $realEnd->add($interval); 
  
    $period = new DatePeriod(new DateTime($start), $interval, $realEnd); 
  
    // Use loop to store date into array 
    foreach($period as $date) {                  
        $array[] = $date->format($format);  
    } 
  
    // Return the array elements 
    return $array; 
} 
} 
  

//delete file from server
if (!function_exists('delete_file_from_server')) {
	function delete_file_from_server($path)
	{
		$full_path = FCPATH . $path;
		if (strlen($path) > 15 && file_exists($full_path)) {
			@unlink($full_path);
		}
	}
}

//generate slug
if (!function_exists('str_slug')) {
	function str_slug($text)
	{
	    $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        //$text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        return 'n-a';
        return $text;
	}
}

if ( ! function_exists('trans'))
{
    function trans($text) {
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = strtolower($text);
        //$text = preg_replace('~[^-\w]+~', '', $text);
        if (empty($text))
        return 'n-a';
        return $text;
    }
}

//check auth
if (!function_exists('auth_check')) {
	function auth_check()
	{
		// Get a reference to the controller object
		$ci =& get_instance();
		return $ci->auth_model->is_logged_in();
	}
}

//check auth
if (!function_exists('limit_text')) {
	function limit_text($string,$len)
	{

	$r =$string;
	$data=(strlen($r) > $len) ? substr($r,0,$len-2).'...' : $r;
	return $data;
	
	}
}

if (!function_exists('number_format_short')) {
function number_format_short($n, $precision = 1 ) {
    
       if($n >= 10000000) $n = (price_format_decimal($n/10000000)) . ' Cr';
		else if($n >= 100000) $n = (price_format_decimal($n/100000)) . ' L';
		else if($n >= 1000) $n = (price_format_decimal($n/1000)) . ' K';
		else if($n == '') $n =  ' 0';
		return $n;
 }
}


if (!function_exists('price_format_decimal')) {
	function price_format_decimal($price)
	{
		return number_format($price, 2, ".", "");
	}
}

if (!function_exists('discount_per')) {
	function discount_per($orgprice,$saleprice)
	{
		 $percent = price_format_decimal((($orgprice - $saleprice)*100) /$orgprice);
	    return	$percent;
	}
}


if (!function_exists('display_rating')) {
	function display_rating($rating){
	  if($rating!='' && $rating!=NULL){
       $output='<div class="fr-can-rating">'; 
       for($count=1; $count<=5; $count++) {
       if($count <= $rating)
       {
        $color = 'filled';
       }
       else
       {
        $color = '';
       }
       $output .= '<i class="fa fa-star '.$color.' "></i>';
       }
      $output .='</div>';	 
	 }
	 else{
	  $output='';   
	 }
	 return $output;
   }
}


if (!function_exists('get_category')) {
	function get_category($id)
	{
		$ci =& get_instance();
		 return $ci->crud_model->get_category_list($id);
		
	}
}

if (!function_exists('clean')) {
function clean($string = false ) {
   return preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
}
}




if (!function_exists('testimonial_image_url')) {
	function testimonial_image_url()
	{
		return base_url()."assets/images/testimonial/";
	}
}

if (!function_exists('product_image_url')) {
	function product_image_url()
	{
		return base_url()."uploads/products/";
	}
}
if (!function_exists('featured_on_url')) {
	function featured_on_url()
	{
		return base_url()."assets/images/featured-on/";
	}
}

if (!function_exists('product_gallery_url')) {
	function product_gallery_url()
	{
		return base_url()."uploads/";
	}
}

if (!function_exists('product_image_url')) {
	function product_image_url()
	{
		return base_url()."uploads/";
	}
}

if (!function_exists('banner_image_url')) {
	function banner_image_url()
	{
		return base_url()."assets/images/banner/";
	}
}


if (!function_exists('new_product_image_url')) {
	function new_product_image_url()
	{
		return base_url()."assets/images/new_launch_product/";
	}
}

if (!function_exists('album_gallery_url')) {
	function album_gallery_url()
	{
		return base_url()."assets/images/medical_camp/gallery/";
	}
}

if (!function_exists('milestones_image_url')) {
	function milestones_image_url()
	{
		return base_url()."assets/images/milestones/";
	}
}


if (!function_exists('inspirations_image_url')) {
	function inspirations_image_url()
	{
		return base_url()."assets/images/inspirations/";
	}
}

if (!function_exists('press_release_image_url')) {
	function press_release_image_url()
	{
		return base_url()."assets/images/press-release/";
	}
}

if (!function_exists('in_news_image_url')) {
	function in_news_image_url()
	{
		return base_url()."assets/images/in-news/";
	}
}

if (!function_exists('album_image_url')) {
	function album_image_url()
	{
		return base_url() . "assets/images/album/";
	}
}


if (!function_exists('price_decimal')) {
	function price_decimal($price){
	     if(is_float($price)){
	        	return number_format($price, 2, ".", ""); 
	     }
	     else{
	       	return number_format($price, 2, ".", ""); 
	     }
	
	}
}

if (!function_exists('price_decimal_three')) {
	function price_decimal_three($price)
	{
		return number_format($price, 3, ".", "");
		//return bcdiv($price, 1, 2);
	}
}

if (!function_exists('get_per_total')) {
function get_per_total($amount,$percent) {
   $tcs_total = ($amount*$percent)/100;
   return price_decimal_three($tcs_total);
      
}
}
  
if (!function_exists('get_discount_total')) {
function get_discount_total($amount,$percent) {
   $tcs_total = ($amount*$percent)/100;
   return price_decimal_three($tcs_total);
      
}
}

if (!function_exists('isValidPhoneNumber')) {
  function isValidPhoneNumber($phone_number){
        return preg_match('/^[0-9]{10}+$/', trim($phone_number));
    }
}
  
if (!function_exists('get_round_off')) {
function get_round_off($grand_total) {
        $decimalPart = $grand_total - floor($grand_total);
		$round_of=0;
		$final_total=0;
        if ($decimalPart >= 0.50) {
            $ceilValue = ceil($grand_total);
            $decimalPart_ = $ceilValue - $grand_total;
            $round_of = number_format($decimalPart_, 2);

            $final_total = $grand_total + $decimalPart_;
        } else {
            $round_of = number_format($decimalPart, 2);
            $final_total = $grand_total - $decimalPart;
			$round_of=-$round_of;
        }

        // Now you can pass $round_of and $final_total to your view
        $data = array(
            'round_of' => $round_of,
            'final_total' => $final_total
        );	
	
     return $data;
      
}
}

if (!function_exists('clean_address')) {
function clean_address($string = false ) {
    
     // Using str_replace() function 
      // to replace the word 
      $res = str_replace( array( '\'', '"','*','"',';', '<', '>' ), '', $string);
      return $res;
}
}

if (!function_exists('get_percentage')) {
function get_percentage($Orgprice,$SalePrice) {
    $percent = (($Orgprice - $SalePrice)*100) /$Orgprice;
      return round($percent);
}
}

if (!function_exists('get_gst_amt')) {
function get_gst_amt($amount,$percent) {
   $gst_amount = $amount-($amount*(100/(100+$percent)));
   return price_format_decimal($gst_amount);
      
}
}
if (!function_exists('excl_gst_amt')) {
function excl_gst_amt($amount,$percent) {
   $gst_amount = $amount-($amount*(100/(100+$percent)));
   $final_amount = $amount-$gst_amount;
   return price_format_decimal($final_amount);
      
}
}


//price formatted
if (!function_exists('priceFormatted')) {
    function priceFormatted($price, $convertCurrency = false){
        //convert currency
            $rate = 1;
            $selectedCurrency = getSelectedCurrency();
            if (isset($selectedCurrency) && isset($selectedCurrency['exchange_rate'])) {
                $rate = $selectedCurrency['exchange_rate'];
                $price = $price * $rate;
            }
        
        $decPoint = '.';
        $thousandsSep = ',';
     
        if (!empty($price)) {
            if (filter_var($price, FILTER_VALIDATE_INT) !== false) {
                $price = number_format($price, 0, $decPoint, $thousandsSep);
            } else {
                $price = number_format($price, 2, $decPoint, $thousandsSep);
            }
        }
        return priceCurrencyFormat($price, $selectedCurrency);
    }
}

//price currency format
if (!function_exists('priceCurrencyFormat')) {
    function priceCurrencyFormat($price, $selectedCurrency)  {
        
        if (!empty($selectedCurrency)) {
            $currency = $selectedCurrency;
            $space = '';
            if ($currency['symbol_direction'] == 'left') {
                $price = '<span>' . $currency['symbol'] . '</span>' . $space . $price;
            } else {
                $price = $price . $space . '<span>' . $currency['symbol'] . '</span>';
            }
        }
        return $price;
    }
}

if (!function_exists('get_selling_price')) { 
    function get_selling_price($product_id, $variation_id) {
      $CI =& get_instance();
      $CI->load->database(); 
  
      $sql = "SELECT selling_price FROM product_variations WHERE id = ? AND product_id = ?";
      $query = $CI->db->query($sql, array($variation_id, $product_id));
      if ($query->num_rows() > 0) {
          return $query->row()->selling_price;
      }
      
      $sql = "SELECT selling_price FROM erp_uniform_size_prices WHERE id = ? AND uniform_id = ?";
      $query = $CI->db->query($sql, array($variation_id, $product_id));
      return ($query->num_rows() > 0) ? $query->row()->selling_price : 0;
    }
  }

if (!function_exists('get_mrp_price')) { 
    function get_mrp_price($product_id, $variation_id) {
        $CI =& get_instance();
        $CI->load->database(); 

        $sql = "SELECT product_mrp FROM product_variations WHERE id = ? AND product_id = ?";
        $query = $CI->db->query($sql, array($variation_id, $product_id));
        if ($query->num_rows() > 0) {
            return round($query->row()->product_mrp);
        }

        $sql = "SELECT mrp FROM erp_uniform_size_prices WHERE id = ? AND uniform_id = ?";
        $query = $CI->db->query($sql, array($variation_id, $product_id));
        return ($query->num_rows() > 0) ? round($query->row()->mrp) : 0;
    }
}

if (!function_exists('cal_dis_per')) {
    function cal_dis_per($original_price, $discounted_price) {
        if ($original_price <= 0) {
            return 0;
        }
        $discount = $original_price - $discounted_price;
        $discount_percentage = ($discount / $original_price) * 100;
        return round($discount_percentage, 2);
    }
}

if (!function_exists('searchaArray')) {
    function searchaArray($products, $field, $value){
       foreach($products as $key => $product)
       {
          if ( $product[$field] === $value )
             return $key;
       }
       return false;
    }
}

//get selected currency
if (!function_exists('getSelectedCurrency')) {
    function getSelectedCurrency()   {
      	$ci = get_instance();  
        $currency_id=($ci->session->userdata('currency_id') ? $ci->session->userdata('currency_id'): '1');
        // $currency_id='1';
        $get_cur=$ci->common_model->getRowByWhereId('currencies','id,country,code,symbol,exchange_rate,symbol_direction',array('id'=>$currency_id));
        $currency=array(
          'id'               => $get_cur['id'], 
          'code'             => $get_cur['code'], 
          'country'          => $get_cur['country'], 
          'exchange_rate'    => $get_cur['exchange_rate'], 
          'symbol'           => $get_cur['symbol'],  
          'symbol_direction' => $get_cur['symbol_direction'],  
        );
        return $currency;
    }
}

if ( ! function_exists('image_title')){
    function image_title($imageName) {
        $imageNameWithoutExt = pathinfo($imageName, PATHINFO_FILENAME);
        $imageNameWithoutExt = preg_replace('~[^\\pL\d]+~u', ' ', $imageNameWithoutExt);			
        $imageNameWithoutExt = ucwords($imageNameWithoutExt);
			
        return $imageNameWithoutExt;
    }
}

if (!function_exists('isMobileDevice')) {
	function isMobileDevice(){
		return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
	}

}

function star_rating($rating){

    $rating_round = round($rating * 2) / 2;

    if ($rating_round <= 0.5 && $rating_round > 0) {
        return '<span class="star split-50-50"></span><span class="star gray"></span><span class="star gray"></span><span class="star gray"></span><span class="star gray"></span>';
    }

    if ($rating_round <= 1 && $rating_round > 0.5) {
        return '<span class="star"></span><span class="star gray"></span><span class="star gray"></span><span class="star gray"></span><span class="star gray"></span>';
    }

    if ($rating_round <= 1.5 && $rating_round > 1) {
         return '<span class="star"></span><span class="star split-50-50"></span><span class="star gray"></span><span class="star gray"></span><span class="star gray"></span>';
    }

    if ($rating_round <= 2 && $rating_round > 1.5) {
        return '<span class="star"></span><span class="star"></span><span class="star gray"></span><span class="star gray"></span><span class="star gray"></span>';
    }

    if ($rating_round <= 2.5 && $rating_round > 2) {
         return '<span class="star"></span><span class="star"></span><span class="star split-50-50"></span><span class="star gray"></span><span class="star gray"></span>';
    }

    if ($rating_round <= 3 && $rating_round > 2.5) {
        return '<span class="star"></span><span class="star"></span><span class="star"></span><span class="star gray"></span><span class="star gray"></span>';
    }
    if ($rating_round <= 3.5 && $rating_round > 3) {
        return '<span class="star"></span><span class="star"></span><span class="star"></span><span class="star split-50-50"></span><span class="star gray"></span>';
    }
    if ($rating_round <= 4 && $rating_round > 3.5) {
       return '<span class="star"></span><span class="star"></span><span class="star"></span><span class="star"></span><span class="star gray"></span>';
    }
    if ($rating_round <= 4.5 && $rating_round > 4) {
       return '<span class="star"></span><span class="star"></span><span class="star"></span><span class="star"></span><span class="star split-50-50"></span>';
    }
    if ($rating_round <= 5 && $rating_round > 4.5) {
       return '<span class="star"></span><span class="star"></span><span class="star"></span><span class="star"></span><span class="star"></span>';
    }
    
}


if (!function_exists('clean_and_escape')) {
  function clean_and_escape($str){
        $CI =& get_instance();
        $CI->load->helper('security');

        // Remove white spaces and escape the string
        $cleaned_str = html_escape(trim($str));

        return $cleaned_str;
    }
}

if (!function_exists('getClientIp')) {
    function getClientIp() {
	   $ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = getenv('HTTP_CLIENT_IP');
		else if(getenv('HTTP_X_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		else if(getenv('HTTP_X_FORWARDED'))
			$ipaddress = getenv('HTTP_X_FORWARDED');
		else if(getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		else if(getenv('HTTP_FORWARDED'))
		   $ipaddress = getenv('HTTP_FORWARDED');
		else if(getenv('REMOTE_ADDR'))
			$ipaddress = getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';
		return $ipaddress;
    }
}

if (!function_exists('get_city_ip')) {
    function get_city_ip() {
        /*$CI =& get_instance();
        $ip = getClientIp();

        $response = file_get_contents("http://ip-api.com/json/{$ip}");
        $locationData = json_decode($response);

        if ($locationData && $locationData->status === 'success') {
            return $locationData->city; 
        } else {
            return 'Mumbai';
        }*/
    }
}


if (!function_exists('price_currency_format')) {
    function price_currency_format($price, $selectedCurrency)  {
        $currency = $selectedCurrency;
        $space = '';
        $price_final = '<span>' .  $currency   . '</span>' . $space . $price;
        return $price_final;
    }
}

if (! function_exists('remove_js')) {
    function remove_js($description = '') {
        return preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $description);
    }
}

if (!function_exists('isValidPhoneNumber')) {
    function isValidPhoneNumber($phone_number) {
        $cleaned_number = preg_replace('/\s+/', '', trim($phone_number));
        return preg_match('/^[0-9]{10}$/', $cleaned_number);
    }
}


if (!function_exists('priceDb')) {
    function priceDb($price, $convertCurrency = false){
        //convert currency
            $rate = 1;
            $selectedCurrency = getSelectedCurrency();
            if (isset($selectedCurrency) && isset($selectedCurrency['exchange_rate'])) {
                $rate = $selectedCurrency['exchange_rate'];
                $price = $price * $rate;
            }
        
        $decPoint = '.';
        $thousandsSep = '';
     
        if (!empty($price)) {
            if (filter_var($price, FILTER_VALIDATE_INT) !== false) {
                $price = number_format($price, 0, $decPoint, $thousandsSep);
            } else {
                $price = number_format($price, 2, $decPoint, $thousandsSep);
            }
        }
        return $price;
    }
}


if (!function_exists('indian_price')) {
    function indian_price($price){
          // Check if the price is negative
        $is_negative = $price < 0;

        // Remove the negative sign temporarily
        $price = number_format($price, 2, '.', '');
        $price = abs((double)$price);

        $decimal_part = '';

        // Separate the decimal part if it exists
        if (strpos($price, '.') !== false) {
            list($price, $decimal_part) = explode('.', $price);
        }

        $explrestunits = "";
        if (strlen($price) > 3) {
            $lastthree = substr($price, strlen($price) - 3, strlen($price));
            $restunits = substr($price, 0, strlen($price) - 3);
            $restunits = (strlen($restunits) % 2 == 1) ? "0" . $restunits : $restunits;
            $expunit = str_split($restunits, 2);

            for ($i = 0; $i < sizeof($expunit); $i++) {
                if ($i == 0) {
                    $explrestunits .= (int)$expunit[$i] . ","; // Convert first value to integer
                } else {
                    $explrestunits .= $expunit[$i] . ",";
                }
            }
            $thecash = '₹' . $explrestunits . $lastthree;
        } else {
            $thecash = '₹' . $price;
        }

        // Add the decimal part back
        if ($decimal_part != '') {
            $thecash .= '.' . $decimal_part;
        }

        // Add the negative sign back if needed
        if ($is_negative) {
            $thecash = '-' . $thecash;
        }

        return $thecash;
    }
}


if (!function_exists('blogs_url')) {
	function blogs_url()
	{
		return "https://blog.raplgroup.in/";
	}
}

if (!function_exists('alb_image_url')) {
	function alb_image_url()
	{
		return "https://rajasthanherbal.com/assets/images/medical_camp/gallery/";
	}
}

if (!function_exists('cdn_url')) {
	function cdn_url()
	{
		return 'https://rajasthanherbal.com/';
	}
}
 
if (!function_exists('timespan')) {
    function timespan($datetime) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = [
            'y' => 'yr',
            'm' => 'mo',
            'w' => 'wk',
            'd' => 'd',
            'h' => 'hr',
            'i' => 'min',
        ];
        
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . $v;
            } else {
                unset($string[$k]);
            }
        }
        
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }
}

if (!function_exists('get_dynamic_logo')) {
    function get_dynamic_logo($type = 'default') {
        // Get vendor site settings
        $vendor_settings = get_vendor_site_settings();

        // If vendor has a custom logo set, use it
        if (!empty($vendor_settings['logo_path']) && file_exists(FCPATH . $vendor_settings['logo_path'])) {
            return base_url($vendor_settings['logo_path']);
        }

        // Fallback to default logos based on type
        $default_logos = [
            'header' => 'logo.png',
            'modal' => 'logo-white.png',
            'default' => 'logo.png'
        ];

        $logo_name = isset($default_logos[$type]) ? $default_logos[$type] : $default_logos['default'];
        return base_url() . 'assets/images/' . $logo_name;
    }
}
/**
 * Get vendor site settings based on current domain or vendor parameter
 *
 * @return array|null Vendor settings array or null if not found
 */
if (!function_exists('get_vendor_site_settings')) {
    function get_vendor_site_settings()
    {
        $CI =& get_instance();

        // Try to get vendor from URL parameter first
        $vendor_domain = $CI->input->get('erp_clients');

        // If no vendor parameter, try to determine from domain
        if (!$vendor_domain) {
            $host = $_SERVER['HTTP_HOST'];

            // Remove www. if present
            $host = preg_replace('/^www\./', '', $host);

            // Check if it's a subdomain (vendor.domain.com)
            if (strpos($host, '.') !== false) {
                $parts = explode('.', $host);
                if (count($parts) > 2) {
                    // It's a subdomain, get the subdomain part
                    $vendor_domain = $parts[0];
                } else {
                    // It's the main domain, use default
                    $vendor_domain = 'default';
                }
            } else {
                $vendor_domain = 'default';
            }
        }

        // Default settings
        $default_settings = array(
            'logo_path' => 'assets/images/logo.png',
            'favicon_path' => 'assets/images/favicon.png',
            'primary_color' => '#116B31',
            'secondary_color' => '#ffffff',
            'accent_color' => '#28a745',
            'header_bg_color' => '#ffffff',
            'footer_bg_color' => '#f8f9fa',
            'text_primary_color' => '#333333',
            'text_secondary_color' => '#666666',
            'link_color' => '#116B31',
            'link_hover_color' => '#0d5a26',
            'button_primary_bg' => '#116B31',
            'button_primary_text' => '#ffffff',
            'button_secondary_bg' => '#6c757d',
            'button_secondary_text' => '#ffffff',
            'modal_bg_gradient_start' => '#116B31',
            'modal_bg_gradient_end' => '#28a745',
            'modal_button_bg' => '#ffffff',
            'modal_button_text' => '#116B31',
            'since_text' => 'SINCE 1952',
            'is_active' => 1
        );

        try {
            // Connect to master database to get vendor settings
            $master_db = $CI->load->database('master', TRUE);

            // Find vendor by domain
            $master_db->where('domain', $vendor_domain);
            $master_db->where('status', 1); // Only active vendors
            $vendor_query = $master_db->get('erp_clients');

            if ($vendor_query->num_rows() > 0) {
                $vendor = $vendor_query->row_array();
                $vendor_id = $vendor['id'];

                // Get vendor site settings
                $master_db->where('vendor_id', $vendor_id);
                $master_db->where('is_active', 1);
                $settings_query = $master_db->get('vendor_site_settings');

                if ($settings_query->num_rows() > 0) {
                    $settings = $settings_query->row_array();

                    // Merge with defaults to ensure all keys exist
                    return array_merge($default_settings, $settings);
                }
            }
        } catch (Exception $e) {
            // If database connection fails, continue with defaults
            log_message('error', 'Failed to load vendor settings: ' . $e->getMessage());
        }

        // Return default settings if no vendor found or database error
        // Check if we have URL parameters for testing
        $test_logo = $CI->input->get('logo');
        $test_title = $CI->input->get('title');

        // For now, use the uploaded logo path if it exists (now copied to frontend)
        // Try to find the latest uploaded logo
        $logo_dir = FCPATH . 'uploads/vendors_logos/logos/';
        if (is_dir($logo_dir)) {
            $logo_files = glob($logo_dir . 'vendor_18_*.png');
            if (!empty($logo_files)) {
                // Get the most recent logo file
                usort($logo_files, function($a, $b) {
                    return filemtime($b) - filemtime($a);
                });
                $latest_logo = basename($logo_files[0]);
                $uploaded_logo = 'uploads/vendors_logos/logos/' . $latest_logo;
                if (file_exists(FCPATH . $uploaded_logo)) {
                    $default_settings['logo_path'] = $uploaded_logo;
                }
            }
        }

        if ($test_logo) {
            $default_settings['logo_path'] = $test_logo;
        }
        if ($test_title) {
            $default_settings['site_title'] = $test_title;
            $default_settings['meta_title'] = $test_title;
        }

        return $default_settings;
    }
}

/**
 * Generate vendor URL (subdomain-based)
 * 
 * @param string $path Path to append (e.g., 'dashboard', 'products/add')
 * @param string|null $vendor_domain Optional vendor base domain (if not provided, uses current HTTP_HOST or session)
 * @param string $subdomain Subdomain prefix (default: 'master')
 * @return string Full URL with subdomain
 */
if (!function_exists('vendor_url')) {
    function vendor_url($path = '', $vendor_domain = null, $subdomain = 'master') {
        $CI =& get_instance();
        
        // Get vendor base domain
        if (!$vendor_domain) {
            // Try HTTP_HOST first (domain-based routing)
            $http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
            if (strpos($http_host, ':') !== false) {
                $http_host = substr($http_host, 0, strpos($http_host, ':'));
            }
            
            // Check if HTTP_HOST is a vendor domain (not localhost/admin)
            if (!empty($http_host) && 
                strpos($http_host, 'localhost') === false && 
                strpos($http_host, '127.0.0.1') === false &&
                strpos($http_host, 'erp-admin') === false) {
                
                // Extract base domain from subdomain if needed
                if (strpos($http_host, '.') !== false) {
                    $parts = explode('.', $http_host);
                    if (count($parts) >= 2) {
                        // Remove subdomain (first part) to get base domain
                        array_shift($parts);
                        $vendor_domain = implode('.', $parts);
                    } else {
                        $vendor_domain = $http_host;
                    }
                } else {
                    $vendor_domain = $http_host;
                }
            } else {
                // Fallback to session vendor domain
                if (property_exists($CI, 'session') && is_object($CI->session)) {
                    $vendor_domain = $CI->session->userdata('vendor_domain');
                    // Extract base domain if session has subdomain
                    if ($vendor_domain && strpos($vendor_domain, '.') !== false) {
                        $parts = explode('.', $vendor_domain);
                        if (count($parts) >= 2 && $parts[0] === $subdomain) {
                            array_shift($parts);
                            $vendor_domain = implode('.', $parts);
                        }
                    }
                }
            }
        }
        
        if ($vendor_domain) {
            // Check if we're on localhost - use path-based URLs for local development
            $http_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
            if (strpos($http_host, ':') !== false) {
                $http_host = substr($http_host, 0, strpos($http_host, ':'));
            }
            
            $is_localhost = (strpos($http_host, 'localhost') !== false || 
                            strpos($http_host, '127.0.0.1') !== false ||
                            empty($http_host));
            
            if ($is_localhost) {
                // Use path-based URL for localhost (e.g., localhost/erp_books_live/varitty.in/dashboard)
                $path = ltrim($path, '/');
                return base_url($vendor_domain . ($path ? '/' . $path : ''));
            } else {
                // Generate subdomain URL for production (e.g., master.varitty.in/dashboard)
                $full_domain = $subdomain . '.' . $vendor_domain;
                $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
                $path = ltrim($path, '/');
                return $protocol . '://' . $full_domain . ($path ? '/' . $path : '');
            }
        } else {
            // Fallback to path-based URL (for backward compatibility)
            $path = ltrim($path, '/');
            return base_url($path);
        }
    }
}

/**
 * Generate vendor URL (handles both subdomain and path-based routing)
 * 
 * @param string $path URL path (e.g., 'schools/boards')
 * @param string|null $vendor_domain Vendor domain (empty for subdomain routing)
 * @return string Full URL
 */
if (!function_exists('vendor_base_url')) {
    function vendor_base_url($path = '', $vendor_domain = null) {
        $path = ltrim($path, '/');
        
        // If vendor_domain is empty or null, use path directly (subdomain routing)
        if (empty($vendor_domain)) {
            return base_url($path);
        }
        
        // Otherwise, use path-based routing (localhost/domain/path)
        return base_url($vendor_domain . ($path ? '/' . $path : ''));
    }
}


/**
 * Get vendor domain URL directly from erp_clients table
 *
 * @return string
 */
if (!function_exists('get_vendor_domain_url')) {
    function get_vendor_domain_url()
    {
        $CI =& get_instance();

        // Prefer session domain when vendor is logged in (avoids stale/duplicate erp_clients rows).
        if (isset($CI->session)) {
            $session_domain = $CI->session->userdata('domain_url');
            if (empty($session_domain)) {
                $session_domain = $CI->session->userdata('vendor_domain');
            }
            if (!empty($session_domain)) {
                $domain = rtrim((string) $session_domain, '/');
                if (!preg_match('#^https?://#', $domain)) {
                    $domain = 'https://' . $domain;
                }
                return $domain;
            }
        }

        // Load DB if not loaded
        if (!isset($CI->db)) {
            $CI->load->database();
        }

        // Prefer current vendor id when available; otherwise newest row.
        $CI->db->select('domain');
        $vendor_id = NULL;
        if (isset($CI->session)) {
            $vendor_id = $CI->session->userdata('vendor_id');
        }
        if (!empty($vendor_id)) {
            $CI->db->where('id', (int) $vendor_id);
        }
        $row = $CI->db
                  ->order_by('updated_at', 'DESC')
                  ->limit(1)
                  ->get('erp_clients')
                  ->row_array();

        if (empty($row['domain'])) {
            return '';
        }

        $domain = rtrim($row['domain'], '/');

        // Ensure protocol
        if (!preg_match('#^https?://#', $domain)) {
            $domain = 'https://' . $domain;
        }

        return $domain;
    }
}


/**
 * Get vendor domain folder name (filesystem-safe)
 *
 * @return string
 */
if (!function_exists('get_vendor_domain_folder')) {
    function get_vendor_domain_folder()
    {
        $CI =& get_instance();

        // Load DB if not loaded
        if (!isset($CI->db)) {
            $CI->load->database();
        }

        // Fetch domain
        $row = $CI->db
                  ->select('domain')
                  ->limit(1)
                  ->get('erp_clients')
                  ->row_array();

        if (empty($row['domain'])) {
            return 'default'; // fallback safety
        }

        $domain = strtolower(trim($row['domain']));

        // Remove protocol
        $domain = preg_replace('#^https?://#', '', $domain);

        // Remove trailing slash
        $domain = rtrim($domain, '/');

        // Extra safety (filesystem friendly)
        $domain = preg_replace('/[^a-z0-9\.\-]/', '', $domain);

        return $domain ?: 'default';
    }
}

if (!function_exists('get_simple_vendor_logo_url')) {
    function get_simple_vendor_logo_url()
    {
        $CI =& get_instance();

        // Ensure DB is loaded
        if (!isset($CI->db)) {
            $CI->load->database();
        }

        // Fetch first vendor (or adjust WHERE if needed later)
        $row = $CI->db
                  ->select('domain, logo')
                  ->limit(1)
                  ->get('erp_clients')
                  ->row_array();

        if (empty($row) || empty($row['domain']) || empty($row['logo'])) {
            return base_url('assets/images/logo.png');
        }

        $domain = rtrim($row['domain'], '/');
        $logo   = ltrim($row['logo'], '/');

        // Ensure protocol
        if (!preg_match('#^https?://#', $domain)) {
            $domain = 'https://' . $domain;
        }

        return $domain . '/' . $logo;
    }
}

/**
 * Vendor favicon URL for missing product-image fallbacks (grayscale thumbs).
 * Prefers erp_clients.favicon on current vendor, then site-settings, then template default.
 */
if (!function_exists('get_vendor_favicon_url')) {
    function get_vendor_favicon_url()
    {
        $CI =& get_instance();
        $default = base_url('assets/template/img/favicon.png');

        $vendor = NULL;
        if (!empty($CI->current_vendor) && is_array($CI->current_vendor)) {
            $vendor = $CI->current_vendor;
        }

        $try_rel = function ($rel, $domain = '') use ($default) {
            $rel = ltrim((string)$rel, '/');
            if ($rel === '') {
                return '';
            }
            if (defined('FCPATH') && is_file(FCPATH . $rel)) {
                return base_url($rel);
            }
            $domain = rtrim((string)$domain, '/');
            if ($domain !== '') {
                if (!preg_match('#^https?://#i', $domain)) {
                    $domain = 'https://' . $domain;
                }
                return $domain . '/' . $rel;
            }
            return '';
        };

        if ($vendor && !empty($vendor['favicon'])) {
            $url = $try_rel($vendor['favicon'], isset($vendor['domain']) ? $vendor['domain'] : '');
            if ($url !== '') {
                return $url;
            }
        }

        if (function_exists('get_vendor_site_settings')) {
            $settings = get_vendor_site_settings();
            if (!empty($settings['favicon_path'])) {
                $url = $try_rel($settings['favicon_path']);
                if ($url !== '') {
                    return $url;
                }
            }
        }

        if (!isset($CI->db)) {
            $CI->load->database();
        }
        if (isset($CI->db) && $CI->db->table_exists('erp_clients')) {
            $q = $CI->db->select('domain, favicon')->limit(1);
            if ($vendor && !empty($vendor['id'])) {
                $q->where('id', (int)$vendor['id']);
            }
            $row = $q->get('erp_clients')->row_array();
            if (!empty($row['favicon'])) {
                $url = $try_rel($row['favicon'], isset($row['domain']) ? $row['domain'] : '');
                if ($url !== '') {
                    return $url;
                }
            }
        }

        if (is_file(FCPATH . 'assets/template/img/favicon.png')) {
            return $default;
        }
        if (is_file(FCPATH . 'assets/images/favicon.png')) {
            return base_url('assets/images/favicon.png');
        }
        return $default;
    }
}

/**
 * Default product-thumb URL when an image is missing (vendor favicon).
 */
if (!function_exists('vendor_product_fallback_image_url')) {
    function vendor_product_fallback_image_url()
    {
        if (function_exists('get_vendor_favicon_url')) {
            return get_vendor_favicon_url();
        }
        return base_url('assets/template/img/favicon.png');
    }
}

/**
 * Inline onerror handler: swap broken product images to vendor favicon (grayscale via CSS).
 */
if (!function_exists('vendor_product_img_fallback_onerror')) {
    function vendor_product_img_fallback_onerror()
    {
        $fav = htmlspecialchars(vendor_product_fallback_image_url(), ENT_QUOTES, 'UTF-8');
        return "if(!this.dataset.triedFav){this.dataset.triedFav='1';this.classList.add('is-favicon-fallback');this.src='{$fav}';}else{this.onerror=null;}";
    }
}




/**
 * Generate dynamic CSS for vendor colors
 *
 * @param array $settings Vendor settings array
 * @return string CSS string
 */
if (!function_exists('generate_vendor_css')) {
    function generate_vendor_css($settings)
    {
        // Validate settings array
        if (!is_array($settings)) {
            $settings = array();
        }

        $css = "<style>\n";

        // Helper function to validate hex color
        $validate_hex = function($color, $default) {
            if (empty($color) || !is_string($color)) {
                return $default;
            }
            $color = trim($color);
            return (preg_match('/^#[a-fA-F0-9]{6}$/', $color)) ? $color : $default;
        };

        // Primary color variables
        $css .= ":root {\n";
        $css .= "  --primary-color: " . $validate_hex($settings['primary_color'] ?? null, '#116B31') . ";\n";
        $css .= "  --secondary-color: " . $validate_hex($settings['secondary_color'] ?? null, '#ffffff') . ";\n";
        $css .= "  --accent-color: " . $validate_hex($settings['accent_color'] ?? null, '#28a745') . ";\n";
        $css .= "  --header-bg: " . $validate_hex($settings['header_bg_color'] ?? null, '#ffffff') . ";\n";
        $css .= "  --text-primary: " . $validate_hex($settings['text_primary_color'] ?? null, '#333333') . ";\n";
        $css .= "  --text-secondary: " . $validate_hex($settings['text_secondary_color'] ?? null, '#666666') . ";\n";
        $css .= "  --link-color: " . $validate_hex($settings['link_color'] ?? null, '#116B31') . ";\n";
        $css .= "  --link-hover: " . $validate_hex($settings['link_hover_color'] ?? null, '#0d5a26') . ";\n";
        $css .= "  --button-primary-bg: " . $validate_hex($settings['button_primary_bg'] ?? null, '#116B31') . ";\n";
        $css .= "  --button-primary-text: " . $validate_hex($settings['button_primary_text'] ?? null, '#ffffff') . ";\n";
        $css .= "}\n\n";

        // CSS rules moved to static CSS file

        // Custom CSS if provided
        if (!empty($settings['custom_css']) && is_string($settings['custom_css'])) {
            $css .= "\n/* Custom Vendor CSS */\n";
            // Basic sanitization - remove any script tags or dangerous content
            $custom_css = strip_tags($settings['custom_css']);
            // Additional validation - ensure it doesn't contain JavaScript-like syntax
            $custom_css = preg_replace('/javascript\s*:/i', '', $custom_css);
            $custom_css = preg_replace('/expression\s*\(/i', '', $custom_css);
            $css .= $custom_css . "\n";
        }

        $css .= "</style>\n";

        return $css;
    }
}

if (!function_exists('build_uniform_image_url')) {
    function build_uniform_image_url($stored_path, $width = 120, $height = 120, $with_fallbacks = true) {
        if (empty($stored_path)) {
            return '';
        }

        $stored_path = trim($stored_path);

        // Build array of possible paths to try
        $possible_paths = array();

        // If path already includes assets/uploads/, use as is
        if (strpos($stored_path, 'assets/uploads/') !== false) {
            $possible_paths[] = $stored_path;
        }
        // New format: vendors/{vendor_id}/uniforms/images/{filename}
        elseif (strpos($stored_path, 'vendors/') === 0) {
            $possible_paths[] = 'assets/uploads/' . $stored_path;
        }
        // Old format 1: uploads/uniforms/{vendor_id}/{filename}
        elseif (strpos($stored_path, 'uploads/uniforms/') === 0) {
            $possible_paths[] = 'assets/' . $stored_path;
            $possible_paths[] = $stored_path; // Also try root level
        }
        // Old format 2: uniforms/{vendor_id}/{filename} (without uploads/ prefix)
        elseif (strpos($stored_path, 'uniforms/') === 0 && strpos($stored_path, 'uploads/') === false) {
            // Try root level uploads/ first (where old files likely are)
            $possible_paths[] = 'uploads/' . $stored_path;
            // Then try assets/uploads/
            $possible_paths[] = 'assets/uploads/' . $stored_path;
        }
        // Old format: uploads/... (any other uploads path)
        elseif (strpos($stored_path, 'uploads/') === 0) {
            $possible_paths[] = $stored_path; // Root level
            $possible_paths[] = 'assets/' . $stored_path; // Assets level
        }
        // If path doesn't start with any known prefix
        else {
            $possible_paths[] = 'uploads/' . ltrim($stored_path, '/');
            $possible_paths[] = 'assets/uploads/' . ltrim($stored_path, '/');
        }

        // Use first path as primary, others as fallbacks
        $image_url = base_url($possible_paths[0]);
        $fallback_urls = array_slice($possible_paths, 1);

        $style = "width: {$width}px; height: {$height}px; object-fit: cover; border: 2px solid #ddd; border-radius: 4px; display: block;";

        $html = "<img src=\"{$image_url}\" alt=\"Uniform Image\" style=\"{$style}\"";

        if ($with_fallbacks && !empty($fallback_urls)) {
            $html .= " data-fallbacks=\"" . htmlspecialchars(json_encode(array_map(function($p) { return base_url($p); }, $fallback_urls))) . "\"";
        }

        $html .= " onerror=\"(function(img) {
            var fallbacks = img.getAttribute('data-fallbacks');
            if (fallbacks) {
                try {
                    var urls = JSON.parse(fallbacks);
                    var currentIndex = parseInt(img.getAttribute('data-fallback-index') || '0');
                    if (currentIndex < urls.length) {
                        img.setAttribute('data-fallback-index', currentIndex + 1);
                        img.src = urls[currentIndex];
                        return;
                    }
                } catch(e) {}
            }
            img.style.display = 'none';
            var placeholder = document.createElement('div');
            placeholder.style.cssText = 'width: {$width}px; height: {$height}px; background: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center;';
            var icon = document.createElement('i');
            icon.className = 'isax isax-image';
            icon.style.cssText = 'font-size: 20px; color: #999;';
            placeholder.appendChild(icon);
            img.parentNode.appendChild(placeholder);
        })(this)\">";

        return $html;
    }
}



if (!function_exists('jsonResponse')) {
    function jsonResponse($success = true, $message = '', $data = [], $extra = [])    {
        $CI =& get_instance();
        $response = array_merge([
            'success'   => $success,
            'message'   => $message,
            'data'	    => $data,
            'csrf'      => [
                'name' => $CI->security->get_csrf_token_name(),
                'hash' => $CI->security->get_csrf_hash()
            ]
        ], $extra);

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}


if (!function_exists('sanitizeAddress')) {
	function sanitizeAddress($address) {
		$pattern = '/[^a-zA-Z0-9\s\'.,\-\\\\\/]/';
		$sanitizedAddress = preg_replace($pattern, '', $address);		
		return $sanitizedAddress;
	}  
}


if (!function_exists('sanitizeString')) {
	function sanitizeString($input) {
		// Allow only alphabets, space, dash (-), slash (/)
		$sanitized = preg_replace('/[^A-Za-z\s\-\/]/', '', $input);

		$sanitized = trim($sanitized);

		return trim($sanitized);
	}
}
if (!function_exists('sanitize_allowed_chars')) {
	function sanitize_allowed_chars($input) {
     	// 1. Convert to uppercase (optional but recommended)
		$input = strtoupper($input);

		// 2. Remove all invalid characters (keep A-Z, space, -, /)
		$input = preg_replace('/[^A-Z\s\-\/]/', '', $input);

		// 3. Remove numbers already handled above, but clean extra spaces
		$input = preg_replace('/\s+/', ' ', $input);

		// 4. Trim starting & ending spaces
		$input = trim($input);

		// 5. Remove trailing dash or slash (e.g., "SET-" → "SET")
		$input = rtrim($input, '-/');

		return $input;
    }
}
if (!function_exists('sanitize_sub_category')) {
	function sanitize_sub_category($input = '') {
     	// 1. Convert to uppercase (optional but recommended)
		$input = strtoupper($input);

		// 2. Remove all invalid characters (keep A-Z, space, -, /)
		$input = preg_replace('/[^A-Z\s\-\/]/', '', $input);

		// 3. Remove numbers already handled above, but clean extra spaces
		$input = preg_replace('/\s+/', ' ', $input);

		// 4. Trim starting & ending spaces
		$input = trim($input);

		// 5. Remove trailing dash or slash (e.g., "SET-" → "SET")
		$input = rtrim($input, '-/');

		return $input;
	
	}
}  

if (!function_exists('calculate_bookset_gst')) {
    function calculate_bookset_gst($packages_array) {
        $total_gst_amt = 0;
        $total_price_incl_gst = 0;
        $total_price_excl_gst = 0;
        
        if (!is_array($packages_array) || empty($packages_array)) {
            return [
                'gst_rate' => 0,
                'gst_amt' => 0,
                'price_excl_gst' => 0,
                'price_incl_gst' => 0
            ];
        }
        
        foreach ($packages_array as $pkg) {
            $price = isset($pkg['package_offer_price']) && $pkg['package_offer_price'] > 0 
                ? (float)$pkg['package_offer_price'] 
                : (isset($pkg['package_price']) ? (float)$pkg['package_price'] : 0);
            
            $gst_rate = isset($pkg['gst']) ? (float)$pkg['gst'] : 0;
            
            if ($gst_rate > 0 && $price > 0) {
                $price_excl_gst = $price / (1 + ($gst_rate / 100));
                $gst_amt = $price_excl_gst * ($gst_rate / 100);
                $total_gst_amt += $gst_amt;
                $total_price_incl_gst += $price;
                $total_price_excl_gst += $price_excl_gst;
            } else {
                $total_price_incl_gst += $price;
                $total_price_excl_gst += $price;
            }
        }
        
        $weighted_gst_rate = $total_price_excl_gst > 0 
            ? ($total_gst_amt / $total_price_excl_gst) * 100 
            : 0;
        
        return [
            'gst_rate' => $weighted_gst_rate,
            'gst_amt' => $total_gst_amt,
            'price_excl_gst' => $total_price_excl_gst,
            'price_incl_gst' => $total_price_incl_gst
        ];
    }
}

if (!function_exists('clean_recipient_name')) {
    /**
     * Clean recipient/shipping name by removing corrupted question marks '?'
     * caused by emoji/charset encoding issues, and trimming extra dots/spaces.
     * If name becomes empty or was corrupted, fall back to $fallback_name if available.
     *
     * @param string|null $name
     * @param string|null $fallback_name
     * @return string
     */
    function clean_recipient_name($name, $fallback_name = '') {
        $clean = !empty($name) ? (string)$name : '';
        // Replace ? with empty string
        $clean = str_replace('?', '', $clean);
        // Replace multiple spaces with a single space
        $clean = preg_replace('/\s+/', ' ', $clean);
        // Trim trailing/leading spaces, dots, dashes, underscores
        $clean = trim($clean, " \t\n\r\0\x0B.-_");

        $fallback_clean = !empty($fallback_name) ? (string)$fallback_name : '';
        $fallback_clean = str_replace('?', '', $fallback_clean);
        $fallback_clean = preg_replace('/\s+/', ' ', $fallback_clean);
        $fallback_clean = trim($fallback_clean, " \t\n\r\0\x0B.-_");

        // If clean name is empty, use fallback
        if ($clean === '' && !empty($fallback_clean)) {
            return $fallback_clean;
        }

        // If clean name matches fallback with dots replaced by spaces (e.g. Krishna.Deshmukh vs Krishna Deshmukh)
        if (!empty($fallback_clean) && strcasecmp(str_replace('.', ' ', $clean), $fallback_clean) === 0) {
            return $fallback_clean;
        }

        return $clean;
    }
}

if (!function_exists('get_vendor_payment_config')) {
	/**
	 * Payment gateway credentials from the active tenant erp_clients row
	 * (switched DB for the logged-in vendor URL). No master fallback.
	 *
	 * @return array
	 */
	function get_vendor_payment_config() {
		static $cached = NULL;
		if (is_array($cached)) {
			return $cached;
		}

		$cfg = array(
			'gateway' => '',
			'configured' => FALSE,
			'razorpay_key_id' => '',
			'razorpay_key_secret' => '',
			'ccavenue_merchant_id' => '',
			'ccavenue_access_code' => '',
			'ccavenue_working_key' => '',
			'hdfc_merchant_id' => '',
			'hdfc_api_key' => '',
			'hdfc_reseller_id' => '',
			'hdfc_session_url' => '',
			'checkout_method' => '',
			'label' => 'Pay Online',
		);

		$row = array();
		try {
			$CI =& get_instance();
			if ($CI->db->table_exists('erp_clients')) {
				$select = array();
				foreach (array(
					'payment_gateway',
					'razorpay_key_id',
					'razorpay_key_secret',
					'ccavenue_merchant_id',
					'ccavenue_access_code',
					'ccavenue_working_key',
					'hdfc_merchant_id',
					'hdfc_api_key',
					'hdfc_reseller_id',
					'hdfc_session_url'
				) as $col) {
					if ($CI->db->field_exists($col, 'erp_clients')) {
						$select[] = $col;
					}
				}
				if (!empty($select)) {
					$found = $CI->db->select(implode(',', $select))
						->from('erp_clients')
						->limit(1)
						->get()
						->row_array();
					if (!empty($found)) {
						$row = $found;
					}
				}
			}
		} catch (Exception $e) {
			log_message('error', 'get_vendor_payment_config: ' . $e->getMessage());
		}

		$cfg['gateway'] = strtolower(trim((string)(isset($row['payment_gateway']) ? $row['payment_gateway'] : '')));
		$cfg['razorpay_key_id'] = trim((string)(isset($row['razorpay_key_id']) ? $row['razorpay_key_id'] : ''));
		$cfg['razorpay_key_secret'] = trim((string)(isset($row['razorpay_key_secret']) ? $row['razorpay_key_secret'] : ''));
		$cfg['ccavenue_merchant_id'] = trim((string)(isset($row['ccavenue_merchant_id']) ? $row['ccavenue_merchant_id'] : ''));
		$cfg['ccavenue_access_code'] = trim((string)(isset($row['ccavenue_access_code']) ? $row['ccavenue_access_code'] : ''));
		$cfg['ccavenue_working_key'] = trim((string)(isset($row['ccavenue_working_key']) ? $row['ccavenue_working_key'] : ''));
		$cfg['hdfc_merchant_id'] = trim((string)(isset($row['hdfc_merchant_id']) ? $row['hdfc_merchant_id'] : ''));
		$cfg['hdfc_api_key'] = trim((string)(isset($row['hdfc_api_key']) ? $row['hdfc_api_key'] : ''));
		$cfg['hdfc_reseller_id'] = trim((string)(isset($row['hdfc_reseller_id']) ? $row['hdfc_reseller_id'] : ''));
		$cfg['hdfc_session_url'] = trim((string)(isset($row['hdfc_session_url']) ? $row['hdfc_session_url'] : ''));

		if ($cfg['gateway'] === '') {
			if ($cfg['hdfc_merchant_id'] !== '' && $cfg['hdfc_api_key'] !== '' && $cfg['hdfc_session_url'] !== '') {
				$cfg['gateway'] = 'hdfc';
			} elseif ($cfg['ccavenue_merchant_id'] !== '' && $cfg['ccavenue_access_code'] !== '' && $cfg['ccavenue_working_key'] !== '') {
				$cfg['gateway'] = 'ccavenue';
			} elseif ($cfg['razorpay_key_id'] !== '' && $cfg['razorpay_key_secret'] !== '') {
				$cfg['gateway'] = 'razorpay';
			}
		}

		if ($cfg['gateway'] === 'hdfc'
			&& $cfg['hdfc_merchant_id'] !== ''
			&& $cfg['hdfc_api_key'] !== ''
			&& $cfg['hdfc_session_url'] !== '') {
			$cfg['configured'] = TRUE;
			$cfg['checkout_method'] = 'hdfc';
			$cfg['label'] = 'Pay Online (HDFC)';
			if ($cfg['hdfc_reseller_id'] === '') {
				$cfg['hdfc_reseller_id'] = 'hdfc_reseller';
			}
		} elseif ($cfg['gateway'] === 'ccavenue'
			&& $cfg['ccavenue_merchant_id'] !== ''
			&& $cfg['ccavenue_access_code'] !== ''
			&& $cfg['ccavenue_working_key'] !== '') {
			$cfg['configured'] = TRUE;
			$cfg['checkout_method'] = 'ccavenue';
			$cfg['label'] = 'Pay Online (CCAvenue)';
		} elseif ($cfg['gateway'] === 'razorpay'
			&& $cfg['razorpay_key_id'] !== ''
			&& $cfg['razorpay_key_secret'] !== '') {
			$cfg['configured'] = TRUE;
			$cfg['checkout_method'] = 'razorpay';
			$cfg['label'] = 'Pay Online (Razorpay)';
		}

		$cached = $cfg;
		return $cfg;
	}
}

if (!function_exists('is_online_payment_method')) {
	function is_online_payment_method($method) {
		$method = strtolower(trim((string)$method));
		return in_array($method, array('ccavenue', 'cash_free', 'razorpay', 'hdfc', 'free'), TRUE);
	}
}

if (!function_exists('purchase_school_line_groups')) {
	/**
	 * Group purchase lines by school, keeping the order each school first appears.
	 * grouped is true when at least one line belongs to a school.
	 */
	function purchase_school_line_groups($items) {
		$items = is_array($items) ? $items : array();
		$groups = array();
		$order = array();
		$has_school = FALSE;
		foreach ($items as $line) {
			if (!is_array($line)) {
				continue;
			}
			$sid = isset($line['school_id']) ? (int) $line['school_id'] : 0;
			$name = isset($line['school_name']) ? trim((string) $line['school_name']) : '';
			if ($sid > 0 || $name !== '') {
				$has_school = TRUE;
			}
			if ($sid > 0) {
				$key = 'id:' . $sid;
			} elseif ($name !== '') {
				$key = 'name:' . strtolower($name);
			} else {
				$key = 'none';
			}
			if (!isset($groups[$key])) {
				$groups[$key] = array(
					'school_id' => $sid,
					'school_name' => $name !== '' ? $name : 'No school',
					'lines' => array(),
				);
				$order[] = $key;
			} elseif ($groups[$key]['school_name'] === 'No school' && $name !== '') {
				$groups[$key]['school_name'] = $name;
			}
			$groups[$key]['lines'][] = $line;
		}
		$out = array();
		foreach ($order as $key) {
			$out[] = $groups[$key];
		}
		return array(
			'grouped' => $has_school,
			'groups' => $out,
			'items' => $items,
		);
	}
}

if (!function_exists('purchase_activity_detail_lines')) {
	/**
	 * Turn a purchase activity meta payload into readable change lines.
	 */
	function purchase_activity_detail_lines($meta) {
		if (is_string($meta) && $meta !== '') {
			$decoded = json_decode($meta, TRUE);
			$meta = is_array($decoded) ? $decoded : array('details' => $meta);
		}
		if (!is_array($meta) || empty($meta)) {
			return array();
		}
		$lines = array();
		if (!empty($meta['changes']) && is_array($meta['changes'])) {
			foreach ($meta['changes'] as $change) {
				if (!is_array($change)) {
					continue;
				}
				$field = isset($change['field']) ? (string)$change['field'] : 'Field';
				$from = array_key_exists('from', $change) ? (string)$change['from'] : '';
				$to = array_key_exists('to', $change) ? (string)$change['to'] : '';
				$lines[] = $field . ': ' . ($from !== '' ? $from : '—') . ' → ' . ($to !== '' ? $to : '—');
			}
		}
		if (!empty($meta['lines']) && is_array($meta['lines'])) {
			foreach ($meta['lines'] as $line) {
				if (!is_array($line)) {
					continue;
				}
				$label = isset($line['product']) ? (string)$line['product'] : 'Line';
				if (!empty($line['school'])) {
					$label .= ' (' . $line['school'] . ')';
				}
				$kind = isset($line['kind']) ? (string)$line['kind'] : 'changed';
				if ($kind === 'added') {
					$lines[] = 'Added ' . $label . (!empty($line['summary']) ? ': ' . $line['summary'] : '');
					continue;
				}
				if ($kind === 'removed') {
					$lines[] = 'Removed ' . $label . (!empty($line['summary']) ? ': ' . $line['summary'] : '');
					continue;
				}
				if (!empty($line['changes']) && is_array($line['changes'])) {
					foreach ($line['changes'] as $change) {
						if (!is_array($change)) {
							continue;
						}
						$field = isset($change['field']) ? (string)$change['field'] : 'Field';
						$from = array_key_exists('from', $change) ? (string)$change['from'] : '';
						$to = array_key_exists('to', $change) ? (string)$change['to'] : '';
						$lines[] = $label . ' · ' . $field . ': ' . ($from !== '' ? $from : '—') . ' → ' . ($to !== '' ? $to : '—');
					}
				}
			}
		}
		if (!empty($meta['amounts']) && is_array($meta['amounts'])) {
			foreach ($meta['amounts'] as $name => $amt) {
				if (!is_array($amt)) {
					continue;
				}
				$from = isset($amt['from']) ? number_format((float)$amt['from'], 2) : '0.00';
				$to = isset($amt['to']) ? number_format((float)$amt['to'], 2) : '0.00';
				$diff = isset($amt['diff']) ? (float)$amt['diff'] : ((float)$to - (float)$from);
				$sign = $diff > 0 ? '+' : '';
				$lines[] = ucwords(str_replace('_', ' ', (string)$name)) . ': ₹' . $from . ' → ₹' . $to . ' (' . $sign . number_format($diff, 2) . ')';
			}
		}
		if (!empty($meta['stock']) && is_array($meta['stock'])) {
			foreach ($meta['stock'] as $row) {
				if (!is_array($row)) {
					continue;
				}
				$product = isset($row['product']) ? (string)$row['product'] : 'Product';
				$qty = isset($row['qty']) ? (string)$row['qty'] : '';
				$before = isset($row['stock_before']) ? (string)$row['stock_before'] : '';
				$after = isset($row['stock_after']) ? (string)$row['stock_after'] : '';
				$lines[] = 'Stock ' . $product . ': qty ' . $qty . ', ' . $before . ' → ' . $after;
			}
		}
		$skip = array('changes' => 1, 'lines' => 1, 'amounts' => 1, 'stock' => 1, 'actor_role' => 1, 'invoice_pdf' => 1);
		foreach ($meta as $key => $value) {
			if (isset($skip[$key]) || $value === NULL || $value === '' || is_array($value)) {
				continue;
			}
			$lines[] = ucwords(str_replace('_', ' ', (string)$key)) . ': ' . (string)$value;
		}
		return $lines;
	}
}
	
if (!function_exists('catalog_soft_delete_tables')) {
	function catalog_soft_delete_tables()
	{
		return array(
			'erp_booksets',
			'erp_products',
			'erp_textbooks',
			'erp_notebooks',
			'erp_stationery',
			'erp_uniforms',
			'erp_individual_products',
		);
	}
}

if (!function_exists('ensure_catalog_deleted_at_columns')) {
	function ensure_catalog_deleted_at_columns($db = NULL)
	{
		$CI =& get_instance();
		if ($db === NULL) {
			$db = $CI->db;
		}
		if (!$db) {
			return;
		}
		foreach (catalog_soft_delete_tables() as $table) {
			if (!$db->table_exists($table)) {
				continue;
			}
			$changed = FALSE;
			if (!$db->field_exists('is_deleted', $table)) {
				$db->query("ALTER TABLE `{$table}` ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0, ADD KEY `idx_is_deleted` (`is_deleted`)");
				$changed = TRUE;
			}
			if (!$db->field_exists('deleted_at', $table)) {
				$db->query("ALTER TABLE `{$table}` ADD COLUMN `deleted_at` DATETIME NULL DEFAULT NULL, ADD KEY `idx_deleted_at` (`deleted_at`)");
				$changed = TRUE;
			}
			if (!$db->field_exists('deleted_by', $table)) {
				$db->query("ALTER TABLE `{$table}` ADD COLUMN `deleted_by` VARCHAR(150) NULL DEFAULT NULL");
				$changed = TRUE;
			}
			if ($changed && isset($db->data_cache['field_names'][$table])) {
				unset($db->data_cache['field_names'][$table]);
			}
		}
	}
}

if (!function_exists('catalog_deleted_by_name')) {
	function catalog_deleted_by_name()
	{
		$CI =& get_instance();
		$staff_id = (int) $CI->session->userdata('vendor_staff_id');
		$staff_name = trim((string) $CI->session->userdata('vendor_staff_name'));
		if ($staff_id > 0) {
			return $staff_name !== '' ? $staff_name : 'Staff';
		}
		$vendor_name = trim((string) $CI->session->userdata('vendor_name'));
		if ($vendor_name === '' && !empty($CI->current_vendor['name'])) {
			$vendor_name = trim((string) $CI->current_vendor['name']);
		}
		return $vendor_name !== '' ? $vendor_name : 'Vendor';
	}
}

if (!function_exists('catalog_not_deleted')) {
	function catalog_not_deleted($table, $alias = '')
	{
		$CI =& get_instance();
		if (!$CI->db || !$CI->db->table_exists($table)) {
			return;
		}
		$prefix = ($alias !== '' ? $alias . '.' : '');
		if ($CI->db->field_exists('is_deleted', $table)) {
			$CI->db->where($prefix . 'is_deleted', 0);
			return;
		}
		if ($CI->db->field_exists('deleted_at', $table)) {
			$CI->db->where($prefix . 'deleted_at IS NULL', NULL, FALSE);
		}
	}
}

if (!function_exists('catalog_row_deleted')) {
	function catalog_row_deleted($row)
	{
		if (!is_array($row)) {
			return FALSE;
		}
		if (array_key_exists('is_deleted', $row)) {
			return (int) $row['is_deleted'] === 1;
		}
		return !empty($row['deleted_at']);
	}
}

if (!function_exists('catalog_mark_deleted')) {
	function catalog_mark_deleted($table, $id, $vendor_id = NULL)
	{
		$CI =& get_instance();
		$id = (int) $id;
		if ($id <= 0 || !$CI->db->table_exists($table)) {
			return FALSE;
		}
		ensure_catalog_deleted_at_columns($CI->db);
		$update = array();
		if ($CI->db->field_exists('is_deleted', $table)) {
			$update['is_deleted'] = 1;
		}
		if ($CI->db->field_exists('deleted_at', $table)) {
			$update['deleted_at'] = date('Y-m-d H:i:s');
		}
		if ($CI->db->field_exists('deleted_by', $table)) {
			$update['deleted_by'] = catalog_deleted_by_name();
		}
		if ($CI->db->field_exists('updated_at', $table)) {
			$update['updated_at'] = date('Y-m-d H:i:s');
		}
		if ($table === 'erp_products') {
			if ($CI->db->field_exists('status', $table)) {
				$update['status'] = 0;
			}
		} elseif ($CI->db->field_exists('status', $table)) {
			$update['status'] = 'inactive';
		}
		if (empty($update)) {
			return FALSE;
		}
		$CI->db->where('id', $id);
		if ($vendor_id !== NULL && $CI->db->field_exists('vendor_id', $table)) {
			$CI->db->where('vendor_id', (int) $vendor_id);
		}
		if ($CI->db->field_exists('is_deleted', $table)) {
			$CI->db->where('is_deleted', 0);
		} elseif ($CI->db->field_exists('deleted_at', $table)) {
			$CI->db->where('deleted_at IS NULL', NULL, FALSE);
		}
		return (bool) $CI->db->update($table, $update);
	}
}

if (!function_exists('catalog_soft_delete_legacy')) {
	function catalog_soft_delete_legacy($table, $id, $vendor_id = NULL)
	{
		$CI =& get_instance();
		$id = (int) $id;
		if ($id <= 0) {
			return FALSE;
		}
		catalog_mark_deleted($table, $id, $vendor_id);
		if ($table !== 'erp_products' && $CI->db->table_exists('erp_products')) {
			$CI->db->select('id');
			$CI->db->from('erp_products');
			$CI->db->where('legacy_table', $table);
			$CI->db->where('legacy_id', $id);
			if ($vendor_id !== NULL) {
				$CI->db->where('vendor_id', (int) $vendor_id);
			}
			foreach ($CI->db->get()->result_array() as $row) {
				catalog_mark_deleted('erp_products', $row['id'], $vendor_id);
			}
		}
		return TRUE;
	}
}

// ------------------------------------------------------------------------
/* End of file common_helper.php */
/* Location: ./system/helpers/common.php */

