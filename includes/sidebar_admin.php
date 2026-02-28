<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- <div class="sidebar">
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="modules_list.php">Modules</a>  
    <a href="employees.php">Employees</a>
    <a href="add_module.php">Add Module</a>
    <a href="add_circular.php">Add Circular</a>
    <a href="circulars_list.php">Circular List</a>
    <a href="quiz_manage.php">Quiz Questions</a>
    <a href="quiz_list.php">Quiz Manage</a>
    <a href="circular_reports.php">Circular Reports</a>
    <a href="reports.php">Reports</a>
</div> -->

<div class="sidebar">
<a href="dashboard.php" 
   class="<?php if($current_page=='dashboard.php') echo 'active'; ?>">
   Dashboard
</a>

<a href="modules_list.php" 
   class="<?php if($current_page=='modules_list.php' || $current_page=='add_module.php' || $current_page=='edit_module.php') echo 'active'; ?>">
   Modules
</a>

<a href="employees.php" 
   class="<?php if($current_page=='employees.php' || $current_page=='add_employee.php' || $current_page=='edit_employee.php') echo 'active'; ?>">
   Employees
</a>

<a href="add_circular.php" 
   class="<?php if($current_page=='add_circular.php') echo 'active'; ?>">
   Add Circular
</a>

<a href="circulars_list.php" 
   class="<?php if($current_page=='circulars_list.php' || $current_page=='edit_circular.php') echo 'active'; ?>">
   Circular List
</a>

<a href="quiz_manage.php" 
   class="<?php if($current_page=='quiz_manage.php') echo 'active'; ?>">
   Quiz Questions
</a>

<a href="quiz_list.php" 
   class="<?php if($current_page=='quiz_list.php' || $current_page=='edit_quiz.php') echo 'active'; ?>">
   Quiz Manage
</a>

<a href="circular_reports.php" 
   class="<?php if($current_page=='circular_reports.php') echo 'active'; ?>">
   Circular Reports
</a>

<a href="reports.php" 
   class="<?php if($current_page=='reports.php') echo 'active'; ?>">
   Reports
</a>

<a href="backup_full.php" 
   class="<?php if($current_page=='backup_full.php') echo 'active'; ?>">
   Click Me For Backup
</a>

</div>