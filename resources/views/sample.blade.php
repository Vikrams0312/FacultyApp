<!DOCTYPE html>
<html>
    <head>

        <title>Sample</title>
        <link href="{{url('public/assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css"/>
        <link href="{{url('public/assets/css/jquery-confirm.css')}}" rel="stylesheet" type="text/css"/>
        <link href="{{url('public/assets/css/jquery-confirm.css')}}" rel="stylesheet"/>
    </head>

    <body>

        <button id="subBtn" class="btn btn-danger">Sample</button>
        <button id="mbtn" class="btn btn-primary">Submit</button>
        <button id="edBtn" class="btn btn-dark" >Edit</button>

        <script src="{{url('public/js/jquery-3.7.1.min.js')}}"></script>
        <script src="{{url('public/js/jquery-confirm.js')}}"></script>
        <script>
$(function () {
    $('#subBtn').on('click', function () {
        $.confirm({
            title: 'Hello!',
            content: 'Welcome to test modal.',
            boxWidth: '300px',
            buttons: {
                ok: {
                    text: 'OK',
                    btnClass: 'btn-blue'

                },
                cancel: {
                    text: 'Cancel',
                    btnClass: 'btn-red'
                }

            }
        });
    });
});
$(function () {
    $('#mbtn').on('click', function () {
        var str = `
            <table>
                <tr>
                    <td><input type="text" id="sid"></td>
                </tr>
            </table>`;
        $.confirm({
            title: 'Myalert',
            content: str,
            boxWidth: '300px',
            useBootstrap: false,
            onContentReady: function () {
                this.$content.find('#sid').val();
            },
            buttons: {
                submit: {
                    text: 'Submit',
                    btnClass: 'btn btn-primary',
                    action: function () {
                        var sid = this.$content.find('#sid').val();
                        $.alert(sid);
                    }
                },
                cancel: {
                    text: 'Cancel',
                    btnClass: 'btn-red',
                    action: function () {

                    }
                }
            }
         });
        });
});
$(function () {
    $("#edBtn").on('click', function () {
        $.confirm({
            title: 'Edit',
            boxWidth: '300px',
            content: 'Welcome',
            buttons: {
                ok: {
                    text: 'OK',
                    btnClass: 'btn-green'
                },
                cancel: {
                    text: 'CANCEL',
                    btnClass: 'btn-red'
                }
            }

        });
    });
});
        </script>
    </body>
</html>
