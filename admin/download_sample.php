<?php
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="sample_employee_upload.csv"');

echo "emp_code,name,email,department,designation,password\n";
echo "EMP001,Rahul Kumar,rahul@gmail.com,Operations,Supervisor,123456\n";

exit();
?>

