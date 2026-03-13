<?php
$users = file("data.txt");
?>

<h2>All Users</h2>

<table border="1" cellpadding="8">
<tr>
    <th>First</th>
    <th>Last</th>
    <th>Address</th>
    <th>Country</th>
    <th>Gender</th>
    <th>Username</th>
    <th>Password</th>
    <th>Department</th>
    <th>Actions</th>
</tr>

<?php
foreach($users as $user){

    $data = explode("|", trim($user));

    if(count($data) >= 8){

        echo "<tr>";

        for($i=0; $i<8; $i++){
            echo "<td>".$data[$i]."</td>";
        }

        echo "<td>

        <!-- Delete -->
        <form action='delete_user.php' method='post' style='display:inline;'>
            <input type='hidden' name='username' value='".$data[5]."'>
            <button type='submit'>Delete</button>
        </form>

        <!-- Update -->
        <form action='update_user.php' method='post' style='display:inline;'>
            <input type='hidden' name='username' value='".$data[5]."'>
            <input type='text' name='department' placeholder='New Dept' required>
            <button type='submit'>Update</button>
        </form>

        <!-- View -->
        <form action='view_user.php' method='post' style='display:inline;'>
            <input type='hidden' name='username' value='".$data[5]."'>
            <button type='submit'>View</button>
        </form>

        </td>";

        echo "</tr>";
    }
}
?>

</table>