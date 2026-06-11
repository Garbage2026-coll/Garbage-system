<?php
require_once("db.php");

if(isset($_GET['id'])){

    $payment_id = $_GET['id'];

    /* =========================
       1. GET PAYMENT
    ========================= */
    $stmt = $conn->prepare("
        SELECT * 
        FROM user_payments 
        WHERE id=?
    ");

    $stmt->bind_param("i",$payment_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();

    if($payment){

        /* =========================
           2. UPDATE PAYMENT STATUS
        ========================= */
        $conn->query("
            UPDATE user_payments
            SET status='Paid'
            WHERE id=$payment_id
        ");

        /* =========================
           3. GENERATE RECEIPT NUMBER
        ========================= */
        $receipt_no = "REC-" . date("YmdHis") . "-" . $payment_id;

        /* =========================
           4. INSERT RECEIPT
        ========================= */
        $stmt2 = $conn->prepare("
            INSERT INTO user_receipts
            (user_id, add_payment_user_id, house_number, owner_name, amount, payment_method, receipt_number, status)
            VALUES (?,?,?,?,?,?,?,?)
        ");

        $status = "Paid";

        $stmt2->bind_param(
            "iissdsss",
            $payment['user_id'],
            $payment_id,
            $payment['house_number'],
            $payment['owner_name'],
            $payment['amount'],
            $payment['payment_method'],
            $receipt_no,
            $status
        );

        $stmt2->execute();

        header("Location: view_payments.php?msg=approved");
        exit();
    }
}
?>