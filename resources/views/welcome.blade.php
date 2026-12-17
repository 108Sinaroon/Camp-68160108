<!DOCTYPE HTML>

<html>
    <head>
        <title>Workshop#HTML-FORM</title> <!--<title>My Profile</title>-->
        <link rel="stylesheet" href="/css/mycss.css"/>

        <style>
            h1 {
                color: #204c7a;
            }
            body {
            background-color: #cee7ff;
            font-family:    'Agency FB';
            margin: 0;
            min-height: 50px;
            display: grid;
            place-items: center;
            text-align: center;
            }
        </style>
    </head>

    <body>
        
        <h1></h1>
        <form action="#" method="GET">
            <table>
                <thead>
                <tr>
                    <th colspan="2">
                        <h1>Workshop#HTML-FORM</h1>
                    </th>
                </tr>
                </thead>
                <td>
                    <b>First Name :</b>

                    <input type="text" id="fname" name="fname"><br><br>
                    <b>Last Name :</b>

                    <input type="text" id="fname" name="fname">
                </td>

                <tr>
                    <td>
                    <br><b>Birth MM/DD/YYYY :</b>

                    <input type="date" id="Birthdate" name="Birthdate">
                    </td>
                </tr>

                <tr>
                    <td>
                    <b>Age:</b>
                    <input type="number" id="Birthdate" name="Birthdate">
                    </td>
                </tr>

                <tr>
                    <td>
                    <b>Gender:</b>
                <input type="radio" id="Man" name="Gender" value="Man">
                <label for="Man">Man</label>

                <input type="radio" id="Woman" name="Gender" value="Woman">
                <label for="Woman">Woman</label>

                    </td>
                </tr>

                <tr>
                    <td>
                    </td>
                </tr>

                <tr>
                    <td><br><br>
                    <label for="myfile"><b>Your Picture :</b></label>
                    <input type="file" id="myfile" name="myfile">
                    </td>
                </tr>

                <tr>
                    <td>
                        <b>Your Address :</b><br/>
                        <textarea rows="4" cols="30"></textarea>
                    </td>
                </tr>

                <tr>
                    <td>
                        <b>Favorite Color :</b>
                        <!--<select name="snacks" id="food-select">
                        <optgroup label="Fruits">
                            <option value="apple">Apple</option>
                            <option value="orange">Orange</option>
                        </optgroup>-->
                        <select name="Color" id="food-select">
                            <option value="Red">Red</option>
                            <option value="Green">Green</option>
                            <option value="Blue">Blue</option>
                            <option value="Sky Blue">Green</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>
                    <b>Preferred Genre:</b>
                <input type="radio" id="Rock" name="Rock" value="Rock">
                <label for="Rock">Rock</label>

                <input type="radio" id="Classical" name="Classical" value="Classical">
                <label for="Classical">Classical</label>

                <input type="radio" id="Pop" name="Pop" value="Pop">
                <label for="Pop">Pop</label>

                <input type="radio" id="Etc" name="Etc" value="Etc">
                <label for="Etc">Etc</label>
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="checkbox" id="AgreeToCollect" name="AgreeToCollect" value="collected">
                        <label for="AgreeToCollect"> I agree to have my data be collected</label><br>
                    </td>
                </tr>

                <tr>
                    <td>
                        <button type="reset" onclick="location.reload()">Reset</button>
                        
                        &emsp; &emsp; &emsp; &emsp; &emsp;
                        <button type="submit" onclick="location.reload()">Confirm</button>
                    </td>
                </tr>


            </table>
        </form>


    </body>
</html>
