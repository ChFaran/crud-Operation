<?php
include 'connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud Operation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <button class="btn btn-primary my-5"><a href="user.php" class="text-light">Add User</a></button>
        <table class="table">
  <thead>
    <tr>
      <th scope="col">Sr No</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Phone</th>
      <th scope="col">Password</th>
      <th scope="col">Operations</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $sql = "Select * from `crud`";
    $result = mysqli_query($con, $sql);



    if ($result) {
        while($row=mysqli_fetch_assoc($result)){
            $ID = $row['ID'];
            $Name = $row['Name'];
            $Email = $row['Email'];
            $Phone = $row['Phone'];
            $Password = $row['Password'];
            echo '<tr>
                <th scope="row">'.$ID.'</th>
                <td>'.$Name.'</td>
                <td>'.$Email.'</td>
                <td>'.$Phone.'</td>
                <td>'.$Password.'</td>
                <td>
                <button class="btn btn-primary"><a href="update.php?updateid='.$ID.'" class="text-light">Update</a></button>
                <button class="btn btn-danger"><a href="delete.php?deleteid='.$ID.'" class="text-light">Delete</a></button>
                </td>
                </tr>';
        }
    }
    
    ?>
    
  </tbody>
</table>    
    </div>
</body>
</html>