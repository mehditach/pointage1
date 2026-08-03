<style type="text/css">
    .login-content {
    background: #2f3f8d;
    -webkit-border-radius: 2px;
    -moz-border-radius: 2px;
    border-radius: 20px;
    color: white;
}
.login-content img{
    width: 272px;
}
.btn-white{
        background: #ffffff;
        /* border: 3px solid #df0333; */
        border-radius: 48px;
        color: black;
        box-shadow: 0px 0px 7px 0px #c4c4c4;
}
</style>

<div class="container">
    <div class="login-wrap">
        <div class="login-content">
            <div class="login-logo">
                <a href="#">
                    <?php echo $this->Html->image('logo.png'); ?>
                </a>
            </div>
            <div class="login-form">
                <?php echo $this->Form->create('User'); ?> 
                <div class="form-group">
                    <label>Matricule</label>
                    <input class="au-input au-input--full" type="text" name="data[User][username]" placeholder="Matricule">
                </div>
                <div class="form-group m-b-20">
                    <label>Mot de passe</label>
                    <input class="au-input au-input--full " type="password" name="data[User][password]" placeholder="Mot de passe">
                </div>
               
                <button class="au-btn au-btn--red btn-white au-btn--block m-t-40 m-b-20" type="submit">SE CONNECTER</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script>
    $(document).ready(function () {
        
        var text1 = $("#flashMessage").text();
        var res = text1.substring(0, 7);
        arrmsg = text1.split(" ").splice(-1);


        if (arrmsg == "incorrect") {
            var htm1 = "<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a> <strong>!</strong>&nbsp;&nbsp;" + text1;
            $("#flashMessage").html(htm1);
            $("#flashMessage").attr("class", "alert alert-danger text-dark");
            $("#flashMessage").attr("role", "alert");
        }

        $("#flashMessage").fadeTo(2000, 500).slideUp(500, function () {
            $("#flashMessage").slideUp(500);
        });
    });
</script>




