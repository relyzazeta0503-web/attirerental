<?php
	
	//import database connector
	require_once '../Model/connector.php';
	

	class AuthenticateModel extends Connector{
		function __construct(){
			parent::__construct();
		}
		
	
		function login($post){
			//create a query
			$sql = "SELECT * FROM user_tb WHERE user_username = ? && user_password = ?";
			
			//prepare query
			$query = $this->conn->prepare($sql);
            //bind paremeter
            $query->bindParam(1, $post['username']);
            $query->bindParam(2, $post['password']);
			//execute query
			$query->execute();
            
			//return
			return $query->fetch(PDO::FETCH_ASSOC);
		}

		function addinventory($post, $imagename){
			//create a query
			$sql = "INSERT INTO `inventory_tb`(`inv_user_id`, `qr_code`, `name`, `desc`, `price`, `img`) 
									VALUES (?, ?, ?, ?, ?,?)";
			
			//prepare query
			$query = $this->conn->prepare($sql);
            //bind paremeter
            $query->bindParam(1, $_SESSION['user_id']);
            $query->bindParam(2, $post['qrcode']);
            $query->bindParam(3, $post['itemname']);
            $query->bindParam(4, $post['itemdesc']);
            $query->bindParam(5, $post['price']);
            $query->bindParam(6, $imagename);
			//execute query
			$query->execute();

			return true;
		}

		function getinventory() {
			$sql = "SELECT * FROM inventory_tb ";
			
			//prepare query
			$query = $this->conn->prepare($sql);
			//execute query
			$query->execute();
            
			//return
			return $query->fetchAll(PDO::FETCH_ASSOC);
		}

		function deleteinventory($id){
			$sql = "DELETE FROM inventory_tb WHERE id = :id";
			$stmt = $this->conn->prepare($sql);
			$stmt->bindParam(':id', $id);
			return $stmt->execute();
		}
		
		function updateinventory($post, $imagename = null) {
			// Start building the SQL query
			$sql = "UPDATE inventory_tb SET 
						qr_code = :qrcode,
						name = :name,
						`desc` = :desc,
						price = :price";
			
			// Only update the image if a new image is provided
			if ($imagename !== null) {
				$sql .= ", img = :img";
			}

			$sql .= " WHERE id = :id";

			// Prepare the query
			$stmt = $this->conn->prepare($sql);

			// Bind the parameters
			$stmt->bindParam(':qrcode', $post['qrcode']);
			$stmt->bindParam(':name', $post['itemname']);
			$stmt->bindParam(':desc', $post['itemdesc']);
			$stmt->bindParam(':price', $post['price']);
			$stmt->bindParam(':id', $post['id']); // assuming 'id' is sent in $post

			if ($imagename !== null) {
				$stmt->bindParam(':img', $imagename);
			}

			// Execute the query
			return $stmt->execute();
		}
				
	}

?>

