
<html>
    <head>
        <title>PHP From Handling</title>
    </head>
    <body>
        <?php
        function pre_r($array) {
            echo '<pre>';
            print_r($array);
            echo '</pre>';
        }
        if(isset($_POST['submit'])){
            pre_r($_POST);
            echo"Name:".$_POST['name'].'<br/>';
            echo"Email:".$_POST['email'].'<br/>';
        }
        ?>
        <from action = "method" = "POST">
            <p>Name: <input type="text" name="name" value=""></p>
            <p>Email: <input type="text" name="email" value=""></p>
                 <input type="submit" name="submit" value="Submit">
</from>
    </body>
    </html>