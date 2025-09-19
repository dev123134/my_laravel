<div>
    <h1>Add New User</h1>

    <form action="adduser" method="post">
        @csrf
        <div>
            <h2>User Skill</h2>
            <input type="checkbox" name="skill[]" value="PHP" id="php" >
            <label for="php">PHP</label>
            <br>
            <input type="checkbox" name="skill[]" value="JAVA" id="java" >
            <label for="java">JAVA</label>
            <br>
            <input type="checkbox" name="skill[]" value="LARAVEL" id="laravel" >
            <label for="laravel">LARAVEL</label>
            <br>
            <input type="checkbox" name="skill[]" value="C" id="c" >
            <label for="c">C</label>
        </div>

        <div>
            <h2>Gender</h2>
            <input type="radio" name="Gender" value="male" id="male" >
            <label for="male">MALE</label>
            <br>
            <input type="radio" name="Gender" value="female" id="female" >
            <label for="female">FEMALE</label>
            <br>
           
        </div>

        <div>
            <h2>City</h2>
            <select name="city" id="">
                <option value="bhuj">Bhuj</option>
                <option value="nkt">Nkt</option>
                <option value="anandsar">Anandsar</option>
            </select>
        </div>
        <div>
            <h3>age</h3>
            <input type="range" name="age" min="18" max="100">
        </div>
        <button>Add New User</button>

    </form>

</div>
