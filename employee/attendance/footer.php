<footer class="footer">
    <div class="footer-container">
        
        <div class="footer-info">
            <p>&copy; <?php echo date("Y"); ?> TSoft Tech. All rights reserved.</p>
           
        </div>
    </div>
</footer>

<style>
    .footer {
        background-color:Black;
        color: white;
        padding: 20px 0;
        text-align: center;
        position: relative; /* Ensure footer appears below content */
        bottom: 0;
        width: 100%;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .footer-links {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: white;
        text-decoration: none;
        margin: 0 15px;
        transition: color 0.3s;
    }

    .footer-links a:hover {
        color: #e83e8c; /* Change color on hover */
    }

    .footer-info p {
        margin: 5px 0;
    }
</style>
