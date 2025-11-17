<?php $this->load->view("sidebar") ?>
<div class="container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-sm-6 col-12">
                <h2>ADD CARD</h2>
            </div>
            <div class="col-sm-6 col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="iconly-Home icli svg-color"></i></a>
                    </li>
                    <li class="breadcrumb-item">Extension Data Tables</li>
                    <li class="breadcrumb-item active">Autofill Datatables</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<?php
$data['unit'] = $unit;
$data['group'] = $group;
$data['reader'] = $reader;
$this->load->view("auth/form_input_card", $data);
?>


<div class="clearfix"></div>
<!-- footer content -->
<?php $this->load->view("footer") ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"
    integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<!-- <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"
    integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous"> -->

<script>
    $(document).ready(function() {
        $('select').selectize({
            sortField: 'text'
        });
    });

    function tSubmit() {
        var card = document.getElementById("nCard")
        var unit = document.getElementById("unit")
        var group = document.getElementById("group")

        if (unit.value != "" && group.value != "") {
            document.getElementById("xSubmit").disabled = false
        } else {
            document.getElementById("xSubmit").disabled = true
        }
    }

    function ambiluid() {
        var xReset = document.getElementById("xReset");
        var xid = document.getElementById("nCard");
        if (xid.value == "") {

            var xhr = new XMLHttpRequest();
            xhr.withCredentials = true;

            xhr.addEventListener("readystatechange", function() {
                if (this.readyState === 4) {

                    xid.value = this.responseText;

                    if (xid.value != "") {
                        xReset.disabled = true;
                        setTimeout(activeReset, 3000);
                    }

                    //alert(this.responseText);
                    //console.log(this.responseText + "test");
                }
            });

            xhr.open("GET", "<?php echo base_url("auth/reader/getNumber") ?>");

            xhr.send();
            console.log("cek");

        }
        setTimeout(ambiluid, 5000)

    }

    function activeReset() {
        var xReset = document.getElementById("xReset");
        xReset.disabled = false;
    }

    //console.log(data[1]['ip'])

    var xhr = new XMLHttpRequest();
    var url = "<?php echo base_url('auth/reader/status'); ?>";
    xhr.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            //document.getElementById("hasil").innerHTML = this.responseText;
            document.getElementById("imgL").hidden = true
            if (this.responseText == "Sukses") {
                document.getElementById("on").hidden = false
                ambiluid();
            } else {
                document.getElementById("off").hidden = false
            }

        }
    };
    xhr.open("GET", url, true);
    xhr.send();
</script>

<!-- /footer content -->