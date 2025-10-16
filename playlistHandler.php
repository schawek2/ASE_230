<?php
    include("playlists.php");   //including the file that holds Class playlists
    
    // This function will get all the playlists a user has by checking the userid 
    // and then putting the playlist names into an array before printing it out in json. If user does not have a playlist
    // nothing will be printed out.
    function getUsersPlaylists($conn, $userid) {
        $sql = "SELECT playlistName FROM playlists WHERE userid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userid);
        $stmt->execute();
        $result = $stmt->get_result();

        $playlists = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                 $playlists[] = $row;
            }
            echo json_encode($playlists);
        }
        else {
            echo json_encode(["message" => "could not get playlist"]);
        }

        $stmt->close();
    }

    // function gets all playlists and lists their playlistID, userID, and playlistName
    function allPlaylists($conn) {
        $sql = "SELECT id, userid, playlistName FROM playlists";
        $result = $conn->query($sql);

        $playlists =[];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                 $playlists[] = $row;
            }
            echo json_encode($playlists);
        }
        else {
            echo json_encode([]);
        }
    }

    // This function will update a playlists name by taking the input and using the playlistid to update it.
    // if it is, then the information will be updated and a line will print saying the playlist was updated.
    // if failed to update, a error message will say unable to update
    function updatePlaylist($conn, $playlistid) {
        $data = json_decode(file_get_contents("php://input"), true);

        if(!$data) {
            echo json_encode(["error" => "Invalid input there cannot be any null values"]);
            return;
        }

        $sql = "UPDATE playlists SET playlistName = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $data['playlistName'], $playlistid);

        if($stmt->execute()) {
            echo json_encode(["message" => "Updated playlist :)"]);
        }
        else {
            echo json_encode(["error" => "Unable to update playlist :("]);
        }

        $stmt->close();


    }

    //This function will update a playlists name by taking the input and checking if it is the correct user id and playlistid.
    // if it is, then the information will be updated and a line will print saying the playlist was updated.
    // if failed to update, a error message will say unable to update
    function updateUsersPlaylist($conn, $userid, $playlistid) {
        $data = json_decode(file_get_contents("php://input"), true);

        if(!$data) {
            echo json_encode(["error" => "Invalid input there cannot be any null values"]);
            return;
        }

        $sql = "UPDATE playlists SET playlistName = ? WHERE userid = ? AND id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $data['playlistName'], $userid, $playlistid);

        if($stmt->execute()) {
            echo json_encode(["message" => "Updated playlist :)"]);
        }
        else {
            echo json_encode(["error" => "Unable to update playlist :("]);
        }

        $stmt->close();


    }

    // this funcation will create a new playlist under the userid. It will take the input of the userid and the new playlist name
    // and then create a new playlist. If success we get a playlists created message, if not error: failed to create.
    function createPlaylist($conn, $userid) {
        $data = json_decode(file_get_contents("php://input"), true);

        if(!$data) {
            echo json_encode(["error" => "Invalid input there cannot be any null values"]);
            return;
        }

        $sql = "INSERT INTO playlists (userid, playlistName) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $userid, $data['playlistName']);

        if($stmt->execute()){
            echo json_encode(["message" => "Playlist created :)"]);
        }
        else {
            echo json_encode(["error"=> "Failed to create Playlist :("]);
        }

        $stmt->close();

    }

    // function will delete a playlist based on the the playlistid. If it was correctly done, we get deleted playlist
    // if not we get an error message that we could not delete playlist
    function deleteByPlaylistId($conn, $playlistid) {

        $sql = "DELETE FROM playlists WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $playlistid);

        if($stmt->execute()) {
            echo json_encode(["message" => "Deleted playlist :)"]);
        }
        else {
            echo json_encode(["error" => "Could not delete playlist :("]);
        }

        $stmt->close();


    }
    
    // function will delete a playlist based on the userid and the playlistid. If it was correctly done, we get deleted playlist
    // if not we get an error message that we could not delete playlist
    function deleteUsersPlaylistId($conn, $userid, $playlistid) {
        $sql = "DELETE FROM playlists WHERE userid = ? AND id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $userid, $playlistid);

        if($stmt->execute()) {
            echo json_encode(["message" => "Deleted playlist :)"]);
        }
        else {
            echo json_encode(["error" => "Could not delete playlist :("]);
        }

        $stmt->close();

    }

    // function will give us the name of a playlist by the playlistid. If there is a playlist with that id, we get the outputted name.
    // if not we get nothing in return.
    function playlistNamebyId($conn, $playlistid) {
        $sql = "SELECT playlistName FROM playlists WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $playlistid);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo json_encode($row);
        }
        else {
            echo json_encode(["error" => "No playlist with this id :("]);
        }

        $stmt->close();
    }

    // function will give us the name of a playlist by the playlistid and userid. If there is a playlist with that id, we get the outputted name.
    // if not we get nothing in return
    function usersPlaylistNamebyId($conn, $userid, $playlistid) {
        $sql = "SELECT playlistName FROM playlists WHERE userid = ? AND id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $userid, $playlistid);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo json_encode($row);
        }
        else {
            echo json_encode(["error" => "No playlist matches with this id and userid :("]);
        }

        $stmt->close();
    }

?>