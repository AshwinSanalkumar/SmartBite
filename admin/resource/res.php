
if(isset($_FILES["image"]["name"]))
                {
                    //get details
                    $image_name=$_FILES['image']['name'];
                    echo $image_name;
                    if($image_name!='')
                    {
                        //availablee
                        $ext1 =explode('.',$image_name);
                        $ext=end($ext1);
                        

                        //rename
                        $image_name = "food-name".rand(0000,9999).'.'.$ext; 
    
                        $source_path=$_FILES['image']['tmp_name'];
    
                        $destination_path="../images/food/".$image_name;
    
                        $upload= move_uploaded_file($source_path,$destination_path);
                        if($upload==FALSE)
                        {
                            $_SESSION['upload']="<div class=error >failed to uplaod image </div>";
                            header("location:".SITEURL."admin/manage-food.php");
                            die();
                        }
                        if($current_image!="")
                        {
                        $remove_path="../images/food/".$current_image;
                        $remove= unlink($remove_path);
                        if($remove==FALSE)
                        {
                            $_SESSION['failed']="<div class='error'>failed to remove current image</div>";
                            header('location:'.SITEURL.'admin/manage-food.php');
                            die();
                        }
                        }
                    }
                    else
                    {
                        $image_name=$current_image;
                    }
                }
                else
                {
                    $image_name=$current_image;
                }