
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees Swap management</title>
    <style>
        #main{
            display: flex;
            justify-content: center;
            padding: 10px 10px;
            margin: 10px 10px;
        }
        .sec2{
            display: flex;
            justify-content: center;
            padding: 10px 10px;
            margin: 10px 10px;
        }
        #div1{
           border: 2px solid black;
           width:100px;
           height:100px;
        }
        #div2{
           border: 2px solid black;
           width:100px;
           height:100px;
        }
        .sec4{
            justify-content: center;
            padding: 10px 10px;
            margin: 3px 2px;
        }   
        .sec5{
            display: flex;
            justify-content: center;
            padding: 10px 10px;
            margin: 10px 10px;
        }

        #popup{
            display:none;
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center; 
        }
    </style>
</head> 
<body>
    <div>
        <div id="main">
            <select id="department" aria-label="Default select example" onchange="changeDepartment(this.value);">
                <option value="HR" selected>HR</option>
                <option value="Development">Development</option>
                <option value="DM">Digital Marketing</option>
                <option value="CRM">CRM</option>
                <option value="Support">Support</option>
            </select>
        </div>
        <div class="sec2" id="emplyoeeDiv">
                <?php
                   require_once 'conn.php';
                  
                    if (isset($_REQUEST['department'])) {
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
        </div>
        <div class="sec5">
            <input type="button" value="Add" style="padding:5px 15px; background: green;" onclick="employeediv();">
        </div>
    </div>
    <!-- Show popup add form -->
    <div id="popup">
        <div id="popupContent" style="background:white; padding:20px;"></div>
    </div>
</body>
</html>
<script src="script.js"></script>