<?php 
session_start(); // Start the session

// Check if the admin user is logged in
if (!isset($_SESSION['user_name2'])) {
    // If admin session is not set, redirect to the login page
    header("Location: login.php");
    exit();
}

include("includes/header.php");
include("includes/sidebar.php");

$con = mysqli_connect('localhost', 'u288428719_attendancew', 'C4xwA9/]', 'u288428719_attendancew');

if ($con->connect_error) {
    die("Connection error");
}
?>

<style>
.btn-primary {
    padding: 5px 5px;  /* Reduce padding for a smaller button */
    font-size: 14px;     /* Reduce the font size */
    height: 28px;        /* Ensure the button adjusts to the content size */
    line-height: 1.4;    /* Adjust the line height */
    border-radius: 3px;  /* Optional: you can modify the border radius if you want */
}

.container-fluid {
    margin-top: 80px;
    margin-left: 10px;
}

/* Media query for desktop view (larger screens) */
@media (min-width: 992px) {
    .container-fluid {
        margin-top: 140px;
        margin-left:290px;
    }
}
</style>

<div class="container-fluid" style="background-color:lavenderblush;">
    <h1 class="h1_index text-center">Full attendance can be seen below.</h1>
    <br>
    
    <!-- Admin Dashboard Button and Search Bar aligned in the same row -->
    <div class="row mb-3">
        <div class="col-md-3">
            <a class="a_color" href="index.php">
                <button type="button" class="btn btn-primary btn-lg">Admin Dashboard</button>
            </a>
        </div>
        <div class="col-md-6 d-flex justify-content-end">
            <!-- Single Search Form for both EID and Name -->
            <form method="GET" action="" class="d-flex">
                <div class="input-group" style="max-width: 300px;"> 
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by EID or Name" value="<?php if (isset($_GET['search'])) echo $_GET['search']; ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                </div>
            </form>
        </div>
    </div>

    <h4 class="text-center">Overall attendance of employees sorted by date.</h4>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>EID</th>
                <th>Name</th>
                <th>Date</th>
                <th>Time</th> <!-- Added Attendance Time column -->
                <th>Present/Absent</th>
            </tr>
        </thead>
        <tbody>

<?php 
// Pagination logic
$limit = 10; // Number of entries to show per page
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 1;
}
$offset = ($page - 1) * $limit;

// Search Filter from single input
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Query to get total records with search filter for both EID and Name
$total_sql = "SELECT COUNT(*) FROM `attendance_taken` WHERE eid LIKE '%$search%' OR name LIKE '%$search%'";
$total_result = mysqli_query($con, $total_sql);
$total_row = mysqli_fetch_array($total_result);
$total_records = $total_row[0];

// Total pages
$total_pages = ceil($total_records / $limit);

// Fetch records with limit and search filter for both EID and Name
$sql = "SELECT * FROM `attendance_taken` WHERE eid LIKE '%$search%' OR name LIKE '%$search%' ORDER BY id ASC LIMIT $limit OFFSET $offset";
$record = mysqli_query($con, $sql);

while($post = mysqli_fetch_assoc($record)) {
?>
    <tr>
        <td><?php echo $post['eid']; ?></td>
        <td><?php echo $post['name']; ?></td>
        <td><?php echo $post['date']; ?></td>
       <td><?php echo isset($post['time']) ? $post['time'] : 'N/A'; ?></td> <!-- Display attendance time -->
        <td>
            <?php 
            if (trim($post['attendance']) == 'Absent') {
                echo '<span style="color: red; font-weight: bold;">' . $post['attendance'] . '</span>';
            } else {
                echo $post['attendance'];
            }
            ?>
        </td>
    </tr>
<?php } ?>    

        </tbody>
    </table>

    <!-- Pagination Links -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if($page > 1) { ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo ($page - 1); ?>&search=<?php echo $search; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            <?php } ?>
            <?php for($i = 1; $i <= $total_pages; $i++) { ?>
                <li class="page-item <?php if($i == $page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>
            <?php if($page < $total_pages) { ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo ($page + 1); ?>&search=<?php echo $search; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </nav>
</div>

<?php include("includes/footer.php"); ?>
