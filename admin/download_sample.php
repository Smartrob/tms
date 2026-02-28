<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="sample_employee_upload.csv"');

echo "emp_code,name,department,password\n";
echo "20431,Rahul Sharma,Operations,qwerty123\n";
echo "20432,Amit Kumar,Maintenance,qwerty123\n";
echo "20433,Priya Singh,Finance,qwerty123\n";

exit();
?>
