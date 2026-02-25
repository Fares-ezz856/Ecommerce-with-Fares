<?php

interface UserInterface{

    public function getallusers();
     public function create($data);
    public function getoneuser($id);
    public function updatedata($id, array $data);
    public function deleteuser($id);

}
