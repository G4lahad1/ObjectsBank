<?php

include 'classes/Account.php';
include 'classes/Customer.php';


$accounts = [
    new Account('20489446', 'Checking', -2500.00), 
    new Account('20148896', 'Savings', 15400.50),
    new Account('20489448', 'Payroll', 35000.00),
    new Account('20489449', 'Investment', -500.00)
];


$customer = new Customer('Kyzer Owen', 'Canicosa', 'kzrcanicosa@gmail.com', $accounts);
?>

<?php include "includes/header.php";?>

    

    <section>
        <h2>Name: <?php echo $customer->getFullName(); ?></h2>

        <table>
            <tr>
                <th>Account Number</th>
                <th>Type</th>
                <th>Balance</th>
            </tr>
            
            <?php
            // Satisfies Step 10
            foreach ($customer->accounts as $account) {
            ?>
                <tr>
                    <td><?php echo $account->number; ?></td>
                    <td><?php echo $account->type; ?></td>

                    <?php
                    // Satisfies Step 12-14
                    if ($account->balance >= 0) {
                        echo '<td class="credit">';
                    } else {
                        echo '<td class="overdrawn">';
                    }
                    
                    // Satisfies Modify Step b (Peso)
                    echo '₱ ' . number_format($account->balance, 2); 
                    ?>
                    </td>
                </tr>
            <?php 
            } 
            ?>
        </table>
    </section>

    <?php include 'includes/footer.php'; ?>

</body>
</html>