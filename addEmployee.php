<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        #addEmpForm{
            display: flex; 
            flex-direction: column;
            align-items: center;
            border:1px solid black;
            padding: 20px 20px;
        } 
        #department{
            margin: 20px 20px;
            padding: 5px 25px;
        }
        .btn{
            background: green;
        }
        .btn2{
            background: red;
        }
    </style>
</head>
<body>
    <div id="addEmpForm">
        <label for="Name">Employee Name</label>
        <input type="text" name="name" id="name" placeholder="Enter The Name">
        <select id="popupDepartment" onchange="changeDepartments(this.value);">
            <option value="HR" selected>HR</option>
            <option value="Development">Development</option>
            <option value="DM">Digital Marketing</option>
            <option value="CRM">CRM</option>
            <option value="Support">Support</option>
        </select>
        <input type="button" class="btn" value="submit" onclick="addEmployee();">
        <input type="button" class="btn2" value="close" onclick="closePopup();">

    </div>
</body>
</html>