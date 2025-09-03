<?php
$students = [
  ['stdNo'=>'20003','stdName'=>'Ahmed Ali','stdEmail'=>'ahmed@gmail.com','stdGAP'=>88.7],
  ['stdNo'=>'30304','stdName'=>'Mona Khalid','stdEmail'=>'mona@gmail.com','stdGAP'=>78.5],
  ['stdNo'=>'10002','stdName'=>'Bilal Hmaza','stdEmail'=>'bilal@gmail.com','stdGAP'=>98.7],
  ['stdNo'=>'10005','stdName'=>'Said Ali','stdEmail'=>'said@gmail.com','stdGAP'=>98.7],
  ['stdNo'=>'10007','stdName'=>'Mohammed ahmed','stdEmail'=>'mohamed@gmail.com','stdGAP'=>98.7],
];
$total = count($students);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8" />
<title>ASS_3</title>
<style>
  body{font-family: Arial, Helvetica, sans-serif;}
  table{border-collapse:collapse; width:800px; margin:20px auto; direction:ltr;}
  thead th{
    border-top:2px solid #000; border-bottom:2px solid #000;
    text-align:left; padding:8px;
  }
  tbody td{padding:8px; border-bottom:1px solid #ccc;}
  tbody tr:nth-child(even){background:#f9f9f9;}
  tfoot td{padding:8px; border-top:1px solid #ccc; text-align:center; font-weight:bold;}
</style>
</head>
<body>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Student No</th>
      <th>Name</th>
      <th>Email</th>
      <th>GAP</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; foreach ($students as $s): ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $s['stdNo']; ?></td>
        <td><?php echo $s['stdName']; ?></td>
        <td><?php echo $s['stdEmail']; ?></td>
        <td><?php echo $s['stdGAP']; ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
  <tfoot>
    <tr>
      <td>Student number:</td>
      <td></td>
      <td><?php echo $total; ?></td>
      <td></td>
      <td></td>
    </tr>
  </tfoot>
</table>

</body>
</html>


