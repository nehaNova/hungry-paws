<?php
    session_start();
    include '../connection.php';

    if(!isset($_SESSION['login']))
    {
        header("Location: login.php");
    }
   
    include 'link.php';
    include 'sidebar.php';
    include 'header.php';

    if(isset($_GET['del']))
    {
        if(mysqli_query($conn,"delete from post where id = '".$_GET['id']."'"))
        {
            echo "<script>alert('Post deleted successfully..!')</script>";
        }
        else
        {
            echo "<script>alert('Unable to delete post..!')</script>";
            echo mysqli_error($conn);
        }
    }

    ?>
    
  <div class="main-content">
    <div class="container-fluid content-top-gap">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Our Work</li>
            </ol>
        </nav>
        
        <div class="card card_border py-2 mb-4">
            <div class="cards__heading">
                <h3>Our Work <a href="add-work.php"><span class="float-right text-primary"><i class="fa fa-calendar"></i> Add Post</span></a></h3>
            </div>
            <div class="card card_border p-lg-5 p-3 mb-4">
          <div class="card-body py-3 p-0">
            <div class="row">
            <table cellpadding="0" cellspacing="0" border="0" class="datatable-1 table table-bordered table-striped	 display table-hover" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
										<th>Posted By</th>
										<th>Posted On</th>
										<th>Title</th>
										<th>Description</th>
										<th>File Type</th>
										<th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php 
                                    $query=mysqli_query($conn,"select id, title, description, date, type, status from post order by id desc");
                                    $cnt=1;
                                    while($row=mysqli_fetch_array($query))
                                    {?>									
                                        <tr>
                                            <td><?php echo htmlentities($cnt);?></td>
                                            <td>Admin</td>
                                            <td><?php echo htmlentities($row['date']);?></td>
                                            <td> <?php echo htmlentities($row['title']);?></td>
                                            <td><?php echo htmlentities($row['description']);?></td>
                                            <td><?php echo htmlentities($row['type']);?></td>
                                            <td> <?php if($row['status']){echo 'Active';}else{echo 'In-Active';}?></td>
                                            <td>
                                                <a href="work.php?id=<?php echo $row['id']?>&del=delete" onClick="return confirm('Are you sure you want to delete?')"><i class="fa fa-trash"></i></a></td>
                                        </tr>
                                        <?php $cnt=$cnt+1; 
                                    } ?>
                                </tbody>			
                            </table>
            </div>
          </div>
        </div>
    </div>
</div>

<?php
    include 'footer.php';
  ?>
  