<div>
    <h2>Add New User</h2>



    <form action="adduser" method="post">
        @csrf
        <div class="input-wrapper">
            <input type="text" placeholder="Enter User Name" name="username" require >
        </div>
         <div class="input-wrapper">
            <input type="text" placeholder="Enter User Email" name="Email">
        </div>
         <div class="input-wrapper">
            <input type="text" placeholder="Enter User city" name="city">
        </div> <div class="input-wrapper">
            <button>Add New User</button>
    </div>
    </form>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
</div>

<style>
    input{
    border: 2px solid orange;
    height: 35px;
    width: 200px;
    border-radius: 2px;
    color: orange;
    }
    .input-wrapper{
        margin:10px;
    }
    button{
    border: 2px solid orange;
    height: 35px;
    width: 200px;
    border-radius: 2px;
    color: orange;
    background-color: yellow;
    cursor: pointer;

    }
</style>