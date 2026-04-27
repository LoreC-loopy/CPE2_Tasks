<?php
class StudentModel
{
	private $db;
	
	public function __construct()
	{
		$this->db = new mysqli("localhost", "root", "", "school_db");
		if ($this->db->connect_error)
		{
			error_log("Records DB Connection Error: " . $this->db->connect_error);
			die('Connection failed: ' . $this->db->connect_error);
		}
	}
	

	public function cleanInput($input)
	{
		return mysqli_real_escape_string($this->db,$input);
	}
	
	
	public function fetch_and_free($result)
	{
		/* $data = [];
		while ($row = mysqli_fetch_assoc($result))
		{
			$data[] = $row;
		}
		mysqli_free_result($result); */
		$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
		// print_r($data);
		return $data;
	}
	
	
	public function getUsernames()
	{
		$result = mysqli_query($this->db, "SELECT `username` FROM accounts");
		$data = $this->fetch_and_free($result);
		// Convert [['password'=>'123']] to ['123']
        return array_column($data, 'username');
	}
	
	
	public function getPasswords()
	{
		$result = mysqli_query($this->db, "SELECT `password` FROM accounts");
		$data = $this->fetch_and_free($result);
		// Convert [['password'=>'123']] to ['123']
        return array_column($data, 'password');
	}
	
	
	public function create($name, $course, $email)
	{
		$result = mysqli_query($this->db, "INSERT INTO student_record (`name`,`course`,`email`) VALUES ('$name', '$course', '$email')");
	}
	
	
	public function getRecordByID($sid)
	{
		$result = mysqli_query($this->db, "SELECT `id`,`name`,`course`,`email` FROM student_record WHERE `id`='$sid'");
		return $this->fetch_and_free($result);
	}
	
	
	public function recordEdit($sid, $name, $course, $email)
	{
		// Check if we actually found a record first!
		$result = mysqli_query($this->db, "UPDATE student_record SET `name`='$name',`course`='$course',`email`='$email' WHERE `id`='$sid'");
	}
	
	
	public function recordDelete($sid)
	{
		$records = $this->getRecordByID($sid);
		
		// Check if we actually found a record first!
		if (!empty($records)) {
			$data   = $records[0]; // Get the first (and only) row
			$id     = $data['id'];
			$name   = $data['name'];
			$course = $data['course'];
			$email  = $data['email'];
			
			$result = mysqli_query($this->db, "DELETE FROM student_record WHERE `id`='$id'");
			return $result;
		}
		return false;
	}
	
	
	public function getAllRecords()
	{
		$result = mysqli_query($this->db, "SELECT * FROM student_record");
		return $this->fetch_and_free($result);
	}
	
	
	public function getRecordByName($name)
	{
		$result = mysqli_query($this->db, "SELECT * FROM student_record WHERE `name`='$name'");
		return $this->fetch_and_free($result);
	}
	
	
	public function getRecordByCourse($course)
	{
		$result = mysqli_query($this->db, "SELECT * FROM student_record WHERE `course`='$course'");
		return $this->fetch_and_free($result);
	}
	
	
	public function getRecordByEmail($email)
	{
		$result = mysqli_query($this->db, "SELECT * FROM student_record WHERE `email`='$email'");
		return $this->fetch_and_free($result);
	}

}

