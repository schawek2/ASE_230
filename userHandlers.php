<?php
    include("users.php");   // includes file that holds the Class users

    // function will get all the users in the database by taking their userid and putting all their information into an array.
    // once all is fetched, they will be printed out in json
    function allUsers($conn) {
        $sql = "SELECT id, name, age, email FROM users";
        $result = $conn->query($sql);

        $listeners =[];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                 $listeners[] = $row;
            }
            echo json_encode($listeners);
        }
        else {
            echo json_encode([]);
        }
    }

    // function will get a user by their id. the result will print out their information, not including the password
    // since it is unsafe.
    function getUser($conn, $id) {
        $sql = "SELECT id, name, age, email FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo json_encode($row);
        }
        else {
            echo json_encode([]);
        }

        $stmt->close();
    }

    // function will create a new user by taking user input and putting it into the database.
    // once user is created we get a success message, if failed, we get an error message.
    function createUser($conn) {
        $data = json_decode(file_get_contents("php://input"), true);

        if(!$data) {
            echo json_encode(["error" => "Invalid input there cannot be any null values"]);
            return;
        }

        $hash_pass = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, age, email, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siss", $data['name'], $data['age'], $data['email'], $hash_pass);
       
        if($stmt->execute()){
            echo json_encode(["message" => "User created :)"]);
        }
        else {
            echo json_encode(["error"=> "Failed to create user :("]);
        }

        $stmt->close();
    }

    // function updates a user by taking the input and finding the correct user id and updating the information of user.
    function updateUser($conn, $id) {
        $data = json_decode(file_get_contents("php://input"), true);

        if(!$data) {
            echo json_encode(["error" => "Invalid input there cannot be any null values"]);
            return;
        }

        $hash_pass = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET name = ?, age = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sissi", $data['name'], $data['age'], $data['email'], $hash_pass, $id);

        if($stmt->execute()) {
            echo json_encode(["message" => "Updated user :)"]);
        }
        else {
            echo json_encode(["error" => "Unable to update user :("]);
        }

        $stmt->close();
    }

    // function will delete a user by their userid.
    function deleteUser($conn, $id) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if($stmt->execute()) {
            echo json_encode(["message" => "Deleted user :)"]);
        }
        else {
            echo json_encode(["error" => "Could not delete user :("]);
        }

        $stmt->close();
    }

?>