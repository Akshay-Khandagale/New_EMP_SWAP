function changeDepartment(department) {
    if (department != "") {
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                // Update employee list container with new department employees
                document.getElementById("emplyoeeDiv").innerHTML = xhttp.responseText;
            }
        };

        // Send the selected department value to employees.php to fetch corresponding employees
        var params = "department=" + encodeURIComponent(department);
        xhttp.open("POST", "changeEmployee.php", true);
        xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhttp.send(params);
    }
}

function changeEmployee(selectElement, target) {
    let department = document.getElementById("department").value;
    var selectedOptions = selectElement.selectedOptions;
    var selectedIds = [];

    // Collect the selected employee IDs
    for (var i = 0; i < selectedOptions.length; i++) {
        selectedIds.push(selectedOptions[i].value);
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById("emplyoeeDiv").innerHTML = xhttp.responseText;
        }
    };

    var params =
        "selectedIds=" + encodeURIComponent(JSON.stringify(selectedIds)) +
        "&target=" + encodeURIComponent(target) +
        "&department=" + encodeURIComponent(department);

    xhttp.open("POST", "changeEmployee.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send(params);
}


function employeediv() {

    var department = document.getElementById("department").value;

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {

            // Put form inside popup
            document.getElementById("popupContent").innerHTML = this.responseText;

            // Show popup
            document.getElementById("popup").style.display = "flex";
        }
    };

    var params = "department=" + encodeURIComponent(department);

    xhttp.open("POST", "addEmployee.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send(params);
}

function addEmployee() {
    let department = document.getElementById("popupDepartment").value;
    let name = document.getElementById("name").value;

    // Validate if name and department are entered
    if (name == '') {
        alert('Please Enter Name');
        document.getElementById("name").focus();
        return;
    }
    if (department == '') {
        alert('Please Select Department');
        document.getElementById("input-department").focus();
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            changeDepartment(department);
        }
    };

    // Send the form data to addEmployee.php for processing
    var params = "department=" + encodeURIComponent(department) + "&name=" + name;
    xhttp.open("POST", "saveEmployee.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send(params);
}

function closePopup() {
    document.getElementById("popup").style.display = "none";
}