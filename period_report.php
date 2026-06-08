<?php 
session_start();
if(!isset($_SESSION['empusername_login'])){
    header("Location: logout");
    exit();
}
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
include('widget.php');

$report = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $form_reset = $_POST['form_reset'];
    if($_SESSION['check_form_submit'] != $form_reset) {
        $_SESSION['check_form_submit'] = $form_reset;
        
        // Process form data here
        // Update $report variable with success or error message
        // e.g., $report = '<div class="alert alert-success">Update successful!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo $basic_style_details_array['basic'].$basic_style_details_array['drop_down']; ?>
</head>
<body>
<section id="container">
    <!--header start-->
    <?php require('header.php'); ?>
    <!--header end-->
    <!--sidebar start-->
    <?php require('sidebar.php'); ?>
    <!--sidebar end-->
    <!--main content start-->
    <section id="main-content">
        <section class="wrapper">
            <?php echo $breadcrumb_details ?>
            <div class="row">
                <?php 
                if($bs_sidebar_details != '') {
                    echo $bs_sidebar_details.$pageloader.'<aside class="profile-info col-lg-9 page_container">';
                } else {
                    echo $pageloader.'<aside class="profile-info col-lg-12 page_container">';
                }
                ?>
                <div id="top_notification">
                    <div class="top_notification_message"><?php echo $report; ?></div>
                </div>
                <div class="col-lg-12">
                    <section class="panel">
                        <div class="panel-body">
                            <div class="form">
                                <form class="cmxform form-horizontal tasi-form" enctype="multipart/form-data" id="signupForm" method="post">
                                    <div class="form-group">
                                        <label for="course_name" class="control-label col-sm-2">Category <span class="text-danger">*</span></label>
                                        <div class="col-sm-3">
                                            <select name="course_name" id="course_name" class="form-control" onchange="this.form.submit()">
                                                <option value="">--Select--</option>
                                                <?php
                                                $sql_section = 'SELECT course_name, total_semester FROM basic_setup_course_tb WHERE del=1 GROUP BY course_name ORDER BY course_name DESC';
                                                $result_section = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_section);
                                                while (($row_section = mysqli_fetch_array($result_section)) != false) {
                                                    $c_name = $row_section['course_name'];
                                                    $course_duration = $row_section['total_semester'];
                                                    echo "<optgroup label='$c_name ($course_duration years) | Regular'>";
                                                    for ($i = 1; $i <= $course_duration; $i++) {
                                                        $ctemp = $c_name . '__' . $i . '__regular';
                                                        $ylabel = convertNYear($i, $c_name);
                                                        echo '<option value="' . $ctemp . '"';
                                                        if ($_POST['course_name'] == $ctemp) echo ' selected';
                                                        echo '>' . $c_name . ' - ' . $ylabel . ' year</option>';
                                                    }
                                                    echo "</optgroup>";
                                                    if ($c_name == 'U.G') {
                                                        echo "<optgroup label='$c_name ($course_duration years) | Additional'>";
                                                        for ($i = 1; $i <= $course_duration; $i++) {
                                                            $ctemp1 = $c_name . '__' . $i . '__additional';
                                                            $ylabel = convertNYear($i, $c_name);
                                                            echo '<option value="' . $ctemp1 . '"';
                                                            if ($_POST['course_name'] == $ctemp1) echo ' selected';
                                                            echo '>' . $c_name . ' - ' . $ylabel . ' year</option>';
                                                        }
                                                        echo "</optgroup>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php
                                    if (isset($_POST['course_name']) && $_POST['course_name'] != '') {
                                        $course_name_temp = $_POST['course_name'];
                                        list($course_name, $course_year, $academic_type) = explode('__', $course_name_temp);

                                        $sql_query = '
                                            SELECT psu.*, pctb.period_day, pctb.period_combine 
                                            FROM period_set_up psu 
                                            LEFT JOIN period_config_tb pctb 
                                            ON psu.id = pctb.id 
                                            AND psu.course_name = pctb.course_name
                                            AND psu.academic_type = pctb.academic_type
                                            WHERE psu.del=1 
                                            AND psu.course_name="' . $course_name . '" 
                                            AND psu.academic_year="' . $course_year . '" 
                                            AND psu.academic_type="' . $academic_type . '"';
                                        $result = mysqli_query($GLOBALS["__CIS_MYSQLI"], $sql_query);

                                        if (mysqli_num_rows($result) > 0) {
                                            echo '<table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Course Name</th>
                                                        <th>Academic Year</th>
                                                        <th>Academic Type</th>
                                                        <th>Days</th>
                                                        <th>Period No</th>
                                                        <th>From Time</th>
                                                        <th>To Time</th>
                                                        <th>Order</th>
                                                        <th>Session</th>
                                                        <th>Combined</th>
                                                        <th>Period Day</th>
                                                        <th>Period Combine</th>
                                                    </tr>
                                                </thead>
                                                <tbody>';
                                            while ($row = mysqli_fetch_array($result)) {
                                                echo '<tr>
                                                    <td>' . $row['id'] . '</td>
                                                    <td>' . $row['course_name'] . '</td>
                                                    <td>' . $row['academic_year'] . '</td>
                                                    <td>' . $row['academic_type'] . '</td>
                                                    <td>' . $row['p_days'] . '</td>
                                                    <td>' . $row['period_no'] . '</td>
                                                    <td>' . $row['from_time'] . '</td>
                                                    <td>' . $row['to_time'] . '</td>
                                                    <td>' . $row['p_order'] . '</td>
                                                    <td>' . $row['session'] . '</td>
                                                    <td>' . $row['p_combined'] . '</td>
                                                    <td>' . $row['period_day'] . '</td>
                                                    <td>' . $row['period_combine'] . '</td>
                                                </tr>';
                                            }
                                            echo '</tbody></table>';
                                        } else {
                                            echo '<div class="alert alert-warning">No records found.</div>';
                                        }
                                    }
                                    ?>
                                    <div class="form-group">
                                        <div class="col-sm-offset-2 col-sm-10">
                                            <input type="hidden" name="form_reset" value="<?php echo date('His').rand(0000,1111);?>" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <?php echo $report ?>
                        </div>
                    </section>
                </div>
            </aside>
            </div>
        </section>
    </section>
    <!--main content end-->
</section>
<span id="update_script"></span>
<?php echo $basic_js_details_array['basic'].$basic_js_details_array['drop_down']; ?>
</body>
</html>
