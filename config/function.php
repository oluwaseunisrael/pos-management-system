<?php
session_start();

require 'dbcon.php';

//input filed validation 
function validation($inputData)
{
	global $conn;

	$validation = mysqli_real_escape_string($conn, $inputData);
	return trim($validation);

}


//// redirect from 1 page to another page with the mesaage stauts

function redirect($url, $status){
$_SESSION['status'] = $status;
header("Location:$url");
exit(0);

}

// display messsage or status after process 

function alertMessage(){
	if (isset($_SESSION['status'])) {
		// code...
		echo'<div class = "alert alert-warning alert-dismissible fade show" role= "alert">
		<h6>'.$_SESSION['status'].'</h6>
		<button type = "button" class = "btn-close" data-bs-dismiss ="alert" arial-label = "close"></button>
		</div>';
		unset($_SESSION['status']);
	}
}


// insert record using this function

function insert($tableName, $data){
	global $conn;
	$table = validation($tableName);
	$columns = array_keys($data);
	$values = array_values($data);
    
    $finalColumn = implode(',',$columns);
    $finalValues = "'".implode("','",$values)."'";

    $query ="INSERT INTO $table ($finalColumn) VALUES ($finalValues)";
    $result = mysqli_query($conn,$query);
    return $result;

}

//update two

function update($table, $data, $id) {
    global $conn; // Use the global connection object

    $set = [];
    foreach ($data as $column => $value) {
        $set[] = "$column = ?";
    }
    $set = implode(", ", $set);

    $sql = "UPDATE $table SET $set WHERE id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        $types = str_repeat('s', count($data)) . 'i';
        $values = array_values($data);
        $values[] = $id;

        mysqli_stmt_bind_param($stmt, $types, ...$values);

        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    } else {
        return false;
    }
}
// Function to update data in a table
function updateds($table, $data, $id) {
    global $conn; // Use the global connection object

    $set = [];
    foreach ($data as $column => $value) {
        $set[] = "$column = ?";
    }
    $set = implode(", ", $set);

    $sql = "UPDATE $table SET $set WHERE id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        $types = str_repeat('s', count($data)) . 'i';
        $values = array_values($data);
        $values[] = $id;

        mysqli_stmt_bind_param($stmt, $types, ...$values);

        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    } else {
        return false;
    }
}

function updated($table, $data, $id) {
    global $conn; // Use the global connection object

    // Ensure $data is an array
    if (!is_array($data)) {
        throw new InvalidArgumentException('Data must be an array');
    }

    // Prepare the SET part of the SQL statement
    $set = [];
    foreach ($data as $column => $value) {
        $set[] = "$column = ?";
    }
    $set = implode(", ", $set);

    // Prepare the SQL statement
    $sql = "UPDATE $table SET $set WHERE id = ?";

    // Prepare the statement
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Determine the types of the parameters
        $types = str_repeat('s', count($data)) . 'i';
        $values = array_values($data);
        $values[] = $id;

        // Bind the parameters
        mysqli_stmt_bind_param($stmt, $types, ...$values);

        // Execute the statement
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    } else {
        throw new Exception('Failed to prepare the SQL statement: ' . mysqli_error($conn));
    }
}


function updatee($table, $data, $id) {
    global $conn; // Use the global connection object

    $set = [];
    foreach ($data as $column => $value) {
        $set[] = "$column = ?";
    }
    $set = implode(", ", $set);

    $sql = "UPDATE $table SET $set WHERE id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        $types = str_repeat('s', count($data)) . 'i';
        $values = array_values($data);
        $values[] = $id;

        mysqli_stmt_bind_param($stmt, $types, ...$values);

        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    } else {
        return false;
    }
}

//get data function

function getALL($tableName, $status = NULL){
	global $conn;
	$table = validation($tableName);
	$status= validation($status);

	if ($status == 'status') {
		// code...
		$query = "SELECT * FROM $table WHERE  status ='0'";

	}else{
		$query = "SELECT * FROM $table";
	}
	return mysqli_query($conn, $query);
}


function getById($tableName, $id){
	global $conn;

	$table = validation($tableName);
	$id = validation($id);

	$query ="SELECT * FROM $table WHERE id = '$id' LIMIT 1";
	$result = mysqli_query($conn, $query);

	 if ($result) {
        if (mysqli_num_rows($result)== 1) {
            $row = mysqli_fetch_assoc($result);

			$response = [
           'status' => 200,
           'data' => $row,
           'message' => 'Record found'

		];
		return $response;
		}else{
			$response = [
           'status' => 404,
           'message' => 'No data found'

		];
		return $response;
		}
	}else{
		$response = [
           'status' => 500,
           'message' => 'something went wrong'

		];
		return $response;
	}
}


//DELETE FUNCTION

function delete($tableName, $id){
    global $conn;
    $table = validation($tableName);
    $id = validation($id);

    // Use prepared statements to avoid SQL injection
    $query = $conn->prepare("DELETE FROM $table WHERE id = ? LIMIT 1");
    $query->bind_param("i", $id);
    $result = $query->execute();
    return $result;
}

function checkParamTd($type) {
    if (isset($_GET[$type])) {
        if ($_GET[$type] != '') {
            return $_GET[$type];
        } else {
            return '<h5>No Id Found</h5>';
        }
    } else {
        return '<h5>No Id Given</h5>';
    }
}

function jsonResponse($status,$status_type,$message){
        $response = [
         'status' => $status,
         'status_type'=>$status_type,
         'message' => $message
        ];
        echo json_encode($response);
        return;
}

 ?>