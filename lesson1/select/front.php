<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        .cont {
            width: 300px;
            margin: auto;
            border: 1px solid black;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
        input, select {
            margin: 5px 0;
            width: 100%;
            box-sizing: border-box;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-weight: bold;
        }
        .checkbox-group, .radio-group {
            margin: 10px 0;
        }
        .checkbox-group input, .radio-group input {
            width: auto;
            margin-right: 5px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .button-group input {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="cont">
        <h2>Registration Form</h2>
        <form action="back.php" method="POST" enctype="multipart/form-data">
            <!-- First Name -->
            <div class="form-group">
                <label for="firstname">First Name:</label>
                <input type="text" name="firstname" id="firstname" required>
            </div>
            
            <!-- Last Name -->
            <div class="form-group">
                <label for="lastname">Last Name:</label>
                <input type="text" name="lastname" id="lastname" required>
            </div>
            
            <!-- Registration Number -->
            <div class="form-group">
                <label for="regnumber">Registration Number:</label>
                <input type="text" name="regnumber" id="regnumber" required>
            </div>
            
            <!-- Department -->
            <div class="form-group">
                <label for="department">Department:</label>
                <select name="department" id="department" required>
                    <option value="" disabled selected>Select Department</option>
                    <option value="Information Technology">Information Technology</option>
                    <option value="Software Engineering">Software Engineering</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Cyber Security">Cyber Security</option>
                </select>
            </div>
            
            <!-- Gender -->
            <div class="form-group">
                <label>Gender:</label>
                <div class="radio-group">
                    <input type="radio" name="gender" id="male" value="male">
                    <label for="male" style="display: inline; font-weight: normal;">Male</label>
                    
                    <input type="radio" name="gender" id="female" value="female">
                    <label for="female" style="display: inline; font-weight: normal;">Female</label>
                </div>
            </div>
            
            <!-- Units -->
            <div class="form-group">
                <label>Units:</label>
                <div class="checkbox-group">
                    <input type="checkbox" name="units[]" id="unit1" value="Database Systems">
                    <label for="unit1" style="display: inline; font-weight: normal;">Database Systems</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" name="units[]" id="unit2" value="Web Development">
                    <label for="unit2" style="display: inline; font-weight: normal;">Web Development</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" name="units[]" id="unit3" value="Mobile Application Development">
                    <label for="unit3" style="display: inline; font-weight: normal;">Mobile Application Development</label>
                </div>
            </div>
            
            <!-- Photo Upload -->
            <div class="form-group">
                <label for="photo">Upload Photo:</label>
                <input type="file" name="photo" id="photo" accept="image/*">
            </div>
            
            <!-- Buttons -->
            <div class="button-group">
                <input type="submit" value="Submit" name="submit">
                <input type="reset" value="Clear">
            </div>
            
            <!-- Note: Search and Delete functionality should be implemented separately -->
            <!-- They don't belong in a registration form typically -->
        </form>
    </div>
</body>
</html>