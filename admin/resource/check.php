<?php include('partial/menu.php');?>

<div class="body">
        <div class="wrapper">
            <h1 class="text-center white">Add categories</h1>
            <br><br>
            <?php
                if(isset($_SESSION["upload"]))
                {
                    echo $_SESSION["upload"];
                    unset($_SESSION["upload"]);
                }
            ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <table class="white tbl-full">
                    <tr>
                        <td>Title</td>
                        <td>
                            <input type="text" name="title" placeholder="category title">
                        </td>
                    </tr>

                    <tr>
                        <td>Select Image :</td>
                        <td>
                            <input type="file" name="image">
                        </td>
                    </tr>
                    <tr>
                        <td>category</td>
                        <td>
                            <select name="category">

                            <?php 
                            $sql="SELECT * FROM tbl_category WHERE active='yes'";
                            $res=mysqli_query($conn,$sql);

                            $count=mysqli_num_rows($res);
                            if($count>0)
                            {
                                while($row=mysqli_fetch_assoc($res))
                                {
                                    $id=$row['id'];
                                    $title=$row['title'];
                                    ?>

                                        <option value="<?php echo $id;?>"><?php echo $title;?></option>
                                    <?php
                                  
                                }
                            }
                            else
                            {
                                ?>

                                <option value="0">No category found</option>
                                <?php
                            }
                        
                        echo $title;
                        ?>

                                
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>Featured :</td>
                        <td>
                            <input type="radio" name="featured" value="yes">Yes
                            <input type="radio" name="featured" value="no">no
                        </td>
                    </tr>

                    <tr>
                        <td>Active :</td>
                        <td>
                        <input type="radio" name="active" value="yes">Yes
                        <input type="radio" name="active" value="no">No
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2"> 
                            <input type="submit" name="submit" value="add category" class="btn-1">
                        </td>
                    </tr>
                </table>
            </form>








<?php include('partial/footer.php');?>