<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Blog</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .btn
        {
            background:#2f3d8f;
        }
        .blog-container {
            display: flex;
            flex-direction: column; /* Stack blogs vertically */
            gap: 20px;
        }

        .blog-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .blog-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            cursor: pointer;
        }

        .blog-card h2 {
            font-size: 1.2em;
            margin: 15px 0;
            color: #444;
            padding: 0 15px;
        }

        .blog-card p {
            color: #666;
            font-size: 0.95em;
            padding: 0 15px 15px;
            text-align: justify;
        }

        .blog-card .btn {
            margin: 10px 15px 15px;
            display: inline-block;
        }

        .like-btn {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .like-btn i {
            margin-right: 8px;
            color: #007bff;
        }
        
        
        .category li
        {
            color:black;
        }
        /* Sidebar Section Styles */
.blog-details__right-item {
    background-color: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    padding: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.blog-details__right-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.blog-details__right-item .title {
    font-size: 1.3em;
    color: #444;
    margin-bottom: 15px;
    padding-left: 15px;
}

.serach-bar {
    display: flex;
    align-items: center;
    margin-top: 10px;
}

.serach-bar input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 1em;
}

.serach-bar button {
    background-color: #2f3d8f;
    color: #fff;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.serach-bar button i {
    font-size: 1.2em;
}

/* Recent Posts and Category Lists */
.single-post, .category {
    list-style: none;
    padding-left: 0;
}

.single-post li, .category li {
    margin-bottom: 15px;
}

.single-post li .con, .category li {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
}

.single-post li .con a {
    font-size: 1em;
    color: black;
    text-decoration: none;
}

.single-post li .con a:hover {
    color:black;
}

.single-post li .con span, .category li span {
    font-size: 0.9em;
    color: black;
}

/* Tags Section */
.tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.tags a {
    background-color: #f1f1f1;
    padding: 8px 12px;
    border-radius: 16px;
    font-size: 0.9em;
    color: black;
    text-decoration: none;
}

.tags a:hover {
    background-color: #007bff;
    color: #fff;
}

    </style>
</head>
<body>
    <div class="container">
    
    <div class="row">
        <!-- Sidebar Section -->
        <div class="col-lg-4 order-1 order-lg-2">
            <div class="blog-details__right-item">
                <div class="item mb-40">
                    <h5 class="title">Search</h5>
                    <div class="serach-bar">
                        <input type="text" placeholder="Search">
                        &nbsp
                        <button>Search</button>
                    </div>
                </div>
                </br>
                <div class="item mb-40">
                    <h5 class="title">Recent Posts</h5>
                    <ul class="single-post">
                        <li>
                            <div class="con">
                                <h6><a href="#" class="primary-hover">Why Is Blog SEO Important?</a></h6>
                                <span>January 05, 2024</span>
                            </div>
                        </li>
                        <li>
                            <div class="con">
                                <h6><a href="blog-details-2.html" class="primary-hover">Write for humans, not search engines</a></h6>
                                <span>January 02, 2024</span>
                            </div>
                        </li>
                        <li>
                            <div class="con">
                                <h6><a href="blog-details-2.html" class="primary-hover">The Basics of SEO Content Writing</a></h6>
                                <span>December 27, 2023</span>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="item mb-40">
                    <h5 class="title">Category</h5>
                    <ul class="category">
                        <li class="pt-0"><a href="#0">All</a> <span>(61)</span></li>
                        <li><a href="#0">Web Development</a> <span>(16)</span></li>
                        <li><a href="#0">Web Design</a> <span>(14)</span></li>
                        <li class="pb-0"><a href="#0">Keyword Research</a> <span>(09)</span></li>
                    </ul>
                </div>
                <div class="item mb-40">
                    <h5 class="title">Popular Tags</h5>
                    <div class="tags">
                        <a href="#0">keyword</a>
                        <a href="#0">research</a>
                        <a href="#0">information</a>
                        <a href="#0">website</a>
                        <a href="#0">page</a>
                        <a href="#0">technical</a>
                        <a href="#0">ios</a>
                        <a href="#0">technology</a>
                        <a href="#0">design</a>
                        <a href="#0">marketing</a>
                        <a href="#0">corporate</a>
                        <a href="#0">seo</a>
                        <a href="#0">tech</a>
                        <a href="#0">media</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blogs Section -->
        <div class="col-lg-8 order-2 order-lg-1">
            <div class="blog-container">
                <?php
                $result = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT 5");

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $blog_id = $row['id'];
                        $like_result = $conn->query("SELECT COUNT(*) AS like_count FROM blog_likes WHERE blog_id = $blog_id");
                        $like_data = $like_result->fetch_assoc();
                        $like_count = $like_data['like_count'];

                        echo '<div class="blog-card mb-40">';
                        echo '<a href="blog_detail.php?id=' . $blog_id . '" class="image d-block">';
                        echo '<img src="' . htmlspecialchars($row['image']) . '" alt="Blog Image">';
                        echo '</a>';
                        echo '<h2>' . htmlspecialchars($row['heading']) . '</h2>';
                        echo '<p>' . substr($row['content'], 0, 150) . '...</p>';
                        echo '<a href="blog_detail.php?id=' . $blog_id . '" class="btn btn-primary">Read More</a>';
                        echo '<div class="like-btn">';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No blogs available.</p>';
                }
                ?>
            </div>
        </div>
    </div>
</div>


</body>
</html>
