<?PHP 
session_start();
if(!$_SESSION['empusername_login']){
header("location:logout");
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php'); 

$flag=$_REQUEST['flag']; 
$success=false;
$frow_data=array();
$file_title='';
$error='Try Again Later...'; 
if($flag==2)
{ 
    $file_name = $_FILES['tattach']['name'];
    $file_size = $_FILES['tattach']['size'];
  
    $fname=explode('.',$file_name);  
   // $attach_id=date('Ym').'01';
    //$path= "naac/$attach_id";
    $path= "naac/";
    if (!file_exists($path)) { mkdir($path, 0777); }
    $path.='/';
    $file_array=array("pdf","doc","docx" );//"jpg", "jpeg", "png", "gif", 
    $imgPreview=strtolower($fname[sizeof($fname)-1]);
    $file_title=substr($file_name, 0, -(strlen($imgPreview)+1));
    if(in_array($imgPreview,$file_array)==true)
    {
        $fileSize= $file_size/1024;
       
        if($fileSize<60546)//62MB
        {
            $fileFname=$file_name;
            $file_name=str_replace(array(' ','(',')'),'_',$file_name);
            $file_path=$path.$file_name; 
            if(file_exists($file_path)){
                //$file_name=date('ymdHis').rand(1000,9999).$file_name;
                $file_name=$file_name.'_'.rand(1,10);
                $file_path=$path.$file_name; 
            } 
            if(move_uploaded_file($_FILES['tattach']['tmp_name'], $file_path))
            {   
               // $success=$attach_id.'/'.$file_name;    
                $success=$file_name;    
            }
            else{
               $error='File not uploaded'; 
            } 
        }
        else{
            $error='File size should be less than 50mb';
        } 
    }
    else{
        $error='Invalid file format';
    } 

    
    if ($success) {
    $output = array("success" => true, "message" => "Success!", "fileUrl" => 
    $success, "fileName" => substr($file_name,0,15), "fileSize" => formatSizeUnits($file_size));
    ////$success, "fileName" => substr($file_name,-8));
} else {
    $output = array("success" => false, "error" => "Oops!", "message" => $error);
}


header("Content-Type: application/json; charset=utf-8");
echo json_encode($output); 
}
function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824)
        {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        }
        elseif ($bytes >= 1048576)
        {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        }
        elseif ($bytes >= 1024)
        {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        }
        elseif ($bytes > 1)
        {
            $bytes = $bytes . ' bytes';
        }
        elseif ($bytes == 1)
        {
            $bytes = $bytes . ' byte';
        }
        else
        {
            $bytes = '0 bytes';
        }

        return $bytes;
}


?>
