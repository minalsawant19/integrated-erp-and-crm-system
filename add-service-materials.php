<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

require_once 'db_connect.php';
include 'header.php';

/* =========================
   CLIENT ID CHECK
========================= */
if (!isset($_GET['client_id'])) {
    echo "Client ID is missing.";
    exit();
}

$client_id = intval($_GET['client_id']);
$used_date = $_GET['used_date'] ?? date('Y-m-d');

/* =========================
   FETCH CLIENT
========================= */
$client_q = mysqli_query(
    $conn,
    "SELECT cust_name FROM tbl_client WHERE id = $client_id"
);

$client = mysqli_fetch_assoc($client_q);

if (!$client) {
    echo "Client not found.";
    exit();
}

/* =========================
   FETCH MATERIALS
========================= */
$materials = mysqli_query(
    $conn,
    "SELECT id, name FROM materials ORDER BY name ASC"
);
?>

<section id="main-content">
    <section class="wrapper">

        <div class="reg-w3">

            <div class="refollowup-card">

                <!-- HEADER -->
                <div class="refollowup-header">

                    <div class="refollowup-title">

                        <span class="phone-icon">📦</span>

                        <div>
                            <h2>Add Materials</h2>

                            <p>
                                Client:
                                <?= htmlspecialchars($client['cust_name']) ?>
                                |
                                Used Date:
                                <?= date('d/m/Y', strtotime($used_date)) ?>
                            </p>
                        </div>

                    </div>

                </div>


                <!-- FORM -->
                <form
                    action="save-service-materials.php"
                    method="POST"
                    class="refollowup-form"
                >

                    <!-- HIDDEN VALUES -->
                    <input
                        type="hidden"
                        name="client_id"
                        value="<?= $client_id ?>"
                    >

                    <input
                        type="hidden"
                        name="used_date"
                        value="<?= htmlspecialchars($used_date) ?>"
                    >


                    <!-- MATERIAL SECTION -->
                    <div id="material-section">

                        <!-- FIRST MATERIAL BLOCK -->
                        <div>

                            <!-- BRANCH + MATERIAL -->
                            <div class="form-row">

                                <!-- BRANCH -->
                                <div class="form-group">

                                    <label>Branch</label>

                                    <select
                                        name="branch_id"
                                        required
                                    >

                                        <option value="">
                                            Select Branch
                                        </option>

                                        <?php
                                        $branches = mysqli_query(
                                            $conn,
                                            "SELECT id, name FROM branches ORDER BY name"
                                        );

                                        while ($b = mysqli_fetch_assoc($branches)):
                                        ?>

                                            <option value="<?= $b['id'] ?>">
                                                <?= htmlspecialchars($b['name']) ?>
                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>


                                <!-- MATERIAL -->
                                <div class="form-group">

                                    <label>Material</label>

                                    <select
                                        name="material_id[]"
                                        required
                                    >

                                        <option value="">
                                            Select Material
                                        </option>

                                        <?php
                                        mysqli_data_seek($materials, 0);

                                        while ($m = mysqli_fetch_assoc($materials)):
                                        ?>

                                            <option value="<?= $m['id'] ?>">
                                                <?= htmlspecialchars($m['name']) ?>
                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>

                            </div>


                            <!-- QUANTITY + UNIT -->
                            <div class="form-row">

                                <!-- QUANTITY -->
                                <div class="form-group">

                                    <label>Quantity</label>

                                    <input
                                        type="number"
                                        name="quantity_used[]"
                                        step="0.001"
                                        placeholder="Enter quantity"
                                        required
                                    >

                                </div>


                                <!-- UNIT -->
                                <div class="form-group">

                                    <label>Unit</label>

                                    <select
                                        name="unit[]"
                                        required
                                    >

                                        <option value="ml">
                                            ml
                                        </option>

                                        <option value="Ltr">
                                            Ltr
                                        </option>

                                        <option value="gm">
                                            gm
                                        </option>

                                        <option value="Kg">
                                            Kg
                                        </option>

                                        <option value="Pc">
                                            Pc
                                        </option>

                                        <option value="Box">
                                            Box
                                        </option>

                                    </select>

                                </div>

                            </div>


                            <!-- REMARKS -->
                            <div class="form-row">

                                <div class="form-group full-width">

                                    <label>Remarks</label>

                                    <input
                                        type="text"
                                        name="remarks[]"
                                        placeholder="Enter remarks"
                                    >

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- ADD ANOTHER MATERIAL -->
                    <div class="form-row">

                        <div class="form-group full-width">

                            <button
                                type="button"
                                class="submit-btn"
                                onclick="addMaterialRow()"
                            >
                                ➕ Add Another Material
                            </button>

                        </div>

                    </div>


                    <!-- SAVE -->
                    <div class="form-row">

                        <div class="form-group full-width">

                            <button
                                type="submit"
                                class="submit-btn"
                            >
                                💾 Save Materials
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </section>
</section>


<script>

/* =========================
   ADD MATERIAL
========================= */
function addMaterialRow() {

    const section = document.getElementById('material-section');

    // First complete material block clone hoga
    const row = section.firstElementChild.cloneNode(true);


    /* =========================
       CLEAR INPUTS
    ========================= */
    row.querySelectorAll('input, select').forEach(function(el) {

        if (el.tagName === 'INPUT') {

            el.value = '';

        } else if (el.tagName === 'SELECT') {

            el.selectedIndex = 0;

        }

    });


    /* =========================
       ADD CANCEL BUTTON
    ========================= */

    const cancelRow = document.createElement('div');

    cancelRow.className = 'form-row';

    cancelRow.innerHTML = `
        <div class="form-group full-width">
            <button
                type="button"
                class="submit-btn"
                onclick="removeMaterialRow(this)"
            >
                ❌ Cancel
            </button>
        </div>
    `;

    row.appendChild(cancelRow);


    /* =========================
       ADD NEW BLOCK
    ========================= */

    section.appendChild(row);

}


/* =========================
   REMOVE MATERIAL
========================= */
function removeMaterialRow(button) {

    const section = document.getElementById('material-section');

    const materialBlock = button.closest('#material-section > div');

    if (materialBlock && section.children.length > 1) {

        materialBlock.remove();

    }

}

</script>


<!-- EXISTING SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/bootstrap.js"></script>

<script src="js/jquery.dcjqaccordion.2.7.js"></script>

<script src="js/scripts.js"></script>

<script src="js/jquery.slimscroll.js"></script>

<script src="js/jquery.nicescroll.js"></script>

<script src="js/jquery.scrollTo.js"></script>

<script src="js/search.js"></script>

</body>
</html>