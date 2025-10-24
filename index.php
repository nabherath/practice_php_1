<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
</head>
<body>

    <main>
        <form action="datahandler.php" method="post">
            <label for="firstname" class="label">First Name</label>
            <input type="text" name="firstname" class="input" placeholder="First Name">

            <label for="lastname" class="label">Last Name</label>
            <input type="text" name="lastname" class="input" placeholder="Last Name">

            <label for="fruit">Fruit</label>
            <select name="fruit" class="fruit">
                <option value="none">None</option>
                <option value="apple">Apple</option>
                <option value="grapes">Grapes</option>
                <option value="watermelon">Watermelon</option>
                <option value="pineapple">pineapple</option>
            </select>

            <button type="submit" name="submit">Submit</button>

            <button type="reset">CLear</button>

            <button type="submit">save</button>
        </form>
    </main>
    
</body>
</html>