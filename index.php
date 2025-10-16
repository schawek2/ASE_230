<?php
    
    include("connection.php");
    include("userHandlers.php");
    include("playlistHandler.php");

    
    header('Content-Type: application/json');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
    header('Access-Control-Allow-Headers: Content-Type');
    header('Access-Control-Allow-Origin: *');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }

    // parsing the url and trimming it
    $folderName = 'project_1';
    $fileName = 'index.php';
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = trim($path, '/');
    $parts = explode('/', $path);

    if($parts[0] === $folderName) {
        array_shift($parts);
    }

    if($parts[0] === $fileName) {
        array_shift($parts);
    }

    //put the url components into variables start, id, next, and last
    $start = $parts[0] ?? '';
    $id = $parts[1] ?? null;
    $next = $parts[2] ?? null;
    $last = $parts[3] ?? null;
    $listenerId = '';
    $playlistid = '';

    if ($start === 'users') {
        if($id && $next === 'playlists' && $last) {
            $listenerId = (int)$id;
            $playlistid = (int)$last;

            if($method === 'GET'){
                usersPlaylistNamebyId($conn, $listenerId, $playlistid);  //GET /users/{id}/playlist/{playlistID} gets playlist name by playlist id and userid
            }
            elseif($method === 'PUT') {
                updateUsersPlaylist($conn, $listenerId, $playlistid);  //PUT /users/{id}/playlists/{id} to update a playlist with playlist id and user id
            }
            elseif ($method === 'DELETE') {
                deleteUsersPlaylistId($conn, $listenerId, $playlistid);  //DELETE /users/{id}/playlist/{id} delete a playlist by id and userid
            }
        }
        elseif($id && $next === 'playlists'){
            $listenerId = (int)$id;

            if($method === 'GET'){
                getUsersPlaylists($conn, $listenerId);   //GET /users/{id}/playlists to get all the playlists of a listener
            }
            elseif($method === 'POST') {
                createPlaylist($conn, $listenerId);  //POST /users/{id}/playlists to create playlist
            }
        }
        elseif($id) {
            $listenerId = (int)$id;

            if($method === 'GET'){
               getUser($conn, $listenerId);  //GET /users/{id} get user by id
            }
            elseif($method === 'PUT'){
                updateUser($conn, $listenerId); //PUT /users/{id} update user by id
            }
            elseif ($method === 'DELETE') {
                deleteUser($conn, $listenerId); //DELETE /users/{id} delete user by id
            }
        }
        else{
            if($method === 'GET'){
                allUsers($conn);  //GET /users get all users
            }
            elseif($method === 'POST'){
                createUser($conn);  //POST /user create a new user
            }
        }
    }
    elseif ($start === 'playlists') {
        
        if($id) {
         $playlistid = (int)$id;

         if($method === 'GET'){
                playlistNamebyId($conn, $playlistid); //GET /playlist/{playlistID} gets playlist name by playlist id
            }
            elseif($method === 'PUT') {
                updatePlaylist($conn, $playlistid);  //PUT /playlists/{id} to update a playlist
            }
            elseif ($method === 'DELETE') {
                deleteByPlaylistId($conn, $playlistid);  //DELETE /playlist/{id} delete a playlist by id 
            }
        }
        else{
            if($method === 'GET'){
                allPlaylists($conn);    // GET /playlists gets all playlists
            }
        }
    }
    else {
        echo json_encode(["error" => "Route not matched or method not allowed"]);   // final check to see if route or method matches.
    }


    $conn->close();
?>