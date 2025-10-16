<?php
// basic class Playlists that can be used for future potentially
    class Playlists {
        private $id;
        private $userid;
        private $playlistName;

        public function playlistId() {
            return $this->id;
        }

        public function playlistUser() {
            return $this->userid;
        }

        public function playlistName() {
            return $this->playlistName;
        }

        public function toArray() {
            return [
                'id' => $this->id,
                'userid' => $this->userid,
                'name' => $this->playlistNamename,
            ];
        }

    }
?>