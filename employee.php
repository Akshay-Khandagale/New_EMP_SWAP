<?php

// Include the database connection file
require_once 'conn.php';

// Bulk update employee targets based on selected IDs and target value
// if (isset($_POST['selectedIds']) && isset($_POST['target'])) {
//     // Decode the selected IDs from JSON format
//     $selectedIds = json_decode($_POST['selectedIds']);
//     $target = $_POST['target']; 

//     // Iterate through each ID to update the target
//     foreach ($selectedIds as $id) {
//         // Use a prepared statement to prevent SQL injection
//         $sql = "UPDATE employee_department SET target = ? WHERE id = ?";
//         $stmt = $conn->prepare($sql);
//         $stmt->bind_param("ss", $target, $id);
//         $stmt->execute();
//     }
// }

            if($_REQUEST['department'] != '') {
                $department = $_REQUEST['department'];
            } else {
                $department = 'HR';
            }
        
            $employees = [];
            $getdata = "select id, name, target from employee_department where department = '$department'";

            $result = mysqli_query($conn, $getdata);
            while($row = mysqli_fetch_assoc($result)){
                $employees[] = $row;
            }
            ?>
            <div id="div1">
                <select class="form-select mb-3" style="width: 100px;" id="one" multiple size="5">
                    <?php
                        foreach($employees as $data){
                            $target = $data["target"];
                            if($target == 1){
                                echo '<option value="' . $data["id"] . '">' . $data["name"] . '</option>';
                            }
                        }
                    ?>
                </select>
            </div>
            <div class="sec4">
                <input type="button" value="RIGHT" style="padding:5px 15px; background: blue;"  onclick="changeEmployee(document.getElementById('one'),0);"><br><br>
                <input type="button" value="LEFT" style="padding:5px 19px; background: blue;" onclick="changeEmployee(document.getElementById('zero'),1);">
            </div>
            <div id="div2">
                <select class="form-select mb-3" style="width: 100px;" id="zero" multiple size="5">
                    <?php
                    foreach($employees as $data){
                            $target = $data["target"];
                            if($target == 0){
                                echo '<option value="' . $data["id"] . '">' . $data["name"] . '</option>';
                            }
                        }
                    ?>
                </select>
            </div>