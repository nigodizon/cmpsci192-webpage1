<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Isaiah Dizon Cars | Student Dealership Project</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f3f5f8; color: #202937; font-family: Arial, Helvetica, sans-serif; line-height: 1.55; }
        .site-shell { width: min(1100px, 94%); margin: 28px auto; background: #fff; border: 1px solid #e0e6ed; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 35px rgba(22, 36, 56, .07); }
        .database-status { padding: 10px max(3%, 18px); background: #eaf2fa; color: #234766; font-size: .85rem; }
        .database-status.failed { background: #fff1ed; color: #923c2a; }
        .site-header, .site-footer { width: 100%; border-collapse: collapse; }
        .site-header td { padding: 32px 16px; }
        .site-header h1 { margin: 0; letter-spacing: -.04em; font-size: clamp(2rem, 5vw, 3.2rem); }
        .site-header p { margin: 4px 0 0; text-align: center; font-size: .95rem; }
        .navbar { width: 100%; border-collapse: collapse; background: #1d344d; }
        .navbar td { padding: 0; width: 25%; text-align: center; border: 1px solid #455970; }
        .navbar a { display: block; padding: 15px 5px; color: white; font-weight: bold; text-decoration: none; }
        .navbar a:hover, .navbar a.active { background: #315777; }
        .main-content { min-height: 300px; padding: 30px clamp(16px, 4vw, 46px); }
        .main-content h1 { margin: 0 0 12px; color: #1c3249; font-size: clamp(1.6rem, 4vw, 2.2rem); }
        .intro { max-width: 760px; margin: 0 auto 26px; text-align: center; color: #516175; }
        .section-heading { margin: 12px 0 15px; color: #20394f; font-size: 1.35rem; }
        .table-scroll { overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; background: #fff; font-size: .92rem; }
        .data-table th, .data-table td { border: 1px solid #d9e1e9; padding: 12px; text-align: left; vertical-align: top; }
        .data-table th { background: #edf3f8; color: #233c55; }
        .data-table tr:nth-child(even) td { background: #f8fafc; }
        .data-table td:first-child { white-space: nowrap; }
        .company-info { padding: 18px clamp(16px, 4vw, 46px); border-top: 1px solid #e1e6eb; background: #f8fafc; }
        .company-info a { color: #1d577f; }
        .site-footer td { padding: 22px 15px; line-height: 1.8; }
        .disclaimer { color: #5a6573; font-size: .82rem; margin: 12px 0 0; }
        @media (max-width: 560px) {
            .site-shell { margin: 10px auto; width: 97%; }
            .navbar a { padding: 12px 3px; font-size: .83rem; }
            .data-table { font-size: .85rem; }
            .data-table th, .data-table td { padding: 9px; }
        }
    </style>
</head>
<body>
<?php
/*
 * Who: Isaiah Dizon
 * What: CMP SCI 192 PHP Lab Web Page Project
 * What: Web Page #2 - Labs 8 through 15
 */

// ------------------ parent class ------------------
class Company789 {
    public $name6 = 'Vacay4Sale';
    private $addr6 = '789 10th St';
    private $city6 = 'New York NY 10001';
    protected $whichpage = 'Home';
    protected $sqldb8 = null;

    public function getHeader935($company, $color) {
        $name = htmlspecialchars($this->name6, ENT_QUOTES, 'UTF-8');
        $data = "<table class='site-header' style='background-color:$color'>";
        $data .= "<tr><td><h1 style='text-align:center'>$name</h1>";
        $data .= "<p>Find your next ride.</p></td></tr></table>";
        return $data;
    }

    public function getFooter732($color) {
        $name = htmlspecialchars($this->name6, ENT_QUOTES, 'UTF-8');
        $address = htmlspecialchars($this->addr6, ENT_QUOTES, 'UTF-8');
        $city = htmlspecialchars($this->city6, ENT_QUOTES, 'UTF-8');
        $data = "<table class='site-footer' style='background-color:$color'>";
        $data .= "<tr><td style='text-align:center'><b>";
        $data .= "$name<br>$address<br>$city";
        $data .= "</b><p class='disclaimer'>Student project for CMP SCI 192. Not a real dealership.</p>";
        $data .= "</td></tr></table>";
        return $data;
    }

    // ------------------ lab 11 methods ------------------
    public function getDatabase673() {
        $dbname = 'unknown';
        try {
            $config = require __DIR__ . '/../DB/db_config.php';
            $dbname = $config['database'];
            $this->sqldb8 = new mysqli(
                $config['host'],
                $config['username'],
                $config['password']
            );
            if (!$this->sqldb8->select_db($dbname)) {
                throw new RuntimeException('Database selection failed');
            }
            print "<div class='database-status'><b>Database " . htmlspecialchars($dbname, ENT_QUOTES, 'UTF-8') . " connect and select complete</b></div>";
        } catch (Throwable $e) {
            if ($this->sqldb8 instanceof mysqli) {
                $this->sqldb8->close();
            }
            $this->sqldb8 = null;
            error_log('Database connection failed: ' . $e->getMessage());
            print "<div class='database-status failed'><b>Database " . htmlspecialchars($dbname, ENT_QUOTES, 'UTF-8') . " connect and select failed</b></div>";
        }
    }

    public function closeDatabase463() {
        if ($this->sqldb8 instanceof mysqli) {
            $this->sqldb8->close();
            $this->sqldb8 = null;
        }
        print "<div class='database-status'><b>Database closed</b></div>";
    }
}

// ------------------ child class ------------------
class Child209 extends Company789 {
    public $main_url = 'https://isaiahphpcourse.alwaysdata.net';
    public $main_email = 'idizon@my.canyons.edu';
    private $navbar_array = array();

    // ------------------ lab 8 methods ------------------
    public function __construct() {
        $this->name6 = 'Isaiah Dizon Cars';
    }

    public function main_info925() {
        $email = htmlspecialchars($this->main_email, ENT_QUOTES, 'UTF-8');
        $url = htmlspecialchars($this->main_url, ENT_QUOTES, 'UTF-8');
        $data = "<div class='company-info'>";
        $data .= "<strong>Email Address: $email</strong><br>";
        $data .= "<a href='$url'>Click HERE for Web Page #1</a>";
        $data .= '</div>';
        return $data;
    }

    // ------------------ lab 9 methods ------------------
    public function create_navbar_array() {
        $fullurl = $this->main_url . '/page2.php';
        $this->navbar_array = array(
            'Home' => "$fullurl?whichpage=Home",
            'Sales' => "$fullurl?whichpage=Sales",
            'Support' => "$fullurl?whichpage=Support",
            'Contacts' => "$fullurl?whichpage=Contacts"
        );
    }

    public function getNavBar457() {
        $data = "<table class='navbar' border='1'><tr>";
        foreach ($this->navbar_array as $name => $url) {
            $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $active = $this->whichpage === $name ? " class='active' aria-current='page'" : '';
            $data .= "<td><a href='$safeUrl'$active>$safeName</a></td>";
        }
        $data .= '</tr></table>';
        return $data;
    }

    public function setWhichPage() {
        $requested = $_GET['whichpage'] ?? 'Home';
        if (is_string($requested) && array_key_exists(ucfirst(strtolower($requested)), $this->navbar_array)) {
            $this->whichpage = ucfirst(strtolower($requested));
        } else {
            $this->whichpage = 'Home';
        }
    }

    // ------------------ lab 10 methods ------------------
    public function displaySpecials535() {
        $data = "<h3 class='section-heading'>Weekly Specials</h3>";
        $data .= "<div class='table-scroll'><table class='data-table' border='1'>";
        $data .= '<tr><th>Product ID</th><th>Vehicle</th><th>Price</th><th>Description</th></tr>';
        $file = @fopen(__DIR__ . '/car.txt', 'r');
        if ($file === false) {
            $data .= "<tr><td colspan='4'>Unable to open car.txt</td></tr>";
        } else {
            while (($line = fgets($file)) !== false) {
                $fields = explode(',', $line, 4);
                if (count($fields) !== 4) { continue; }
                $data .= '<tr>';
                foreach ($fields as $field) {
                    $safe = htmlspecialchars(trim($field), ENT_QUOTES, 'UTF-8');
                    $data .= "<td>$safe</td>";
                }
                $data .= '</tr>';
            }
            fclose($file);
        }
        $data .= '</table></div>';
        return $data;
    }

    // ------------------ lab 12 methods ------------------
    public function getSqlProduct909() {
        $data = "<h3 class='section-heading'>Cars for Sale</h3>";
        $data .= "<div class='table-scroll'><table class='data-table' border='1'>";
        $data .= '<tr><th>Product ID</th><th>Vehicle</th><th>Price</th><th>Description</th></tr>';
        if (!($this->sqldb8 instanceof mysqli)) {
            $data .= "<tr><td colspan='4'>Database connection unavailable</td></tr>";
        } else {
            try {
                $sql = 'SELECT productID, productName, price, productDescription FROM CarProduct ORDER BY productID';
                $result = $this->sqldb8->query($sql);
                if ($result === false) { throw new RuntimeException('CarProduct query failed'); }
                while ($row = $result->fetch_assoc()) {
                    $data .= '<tr>';
                    foreach (array('productID', 'productName', 'price', 'productDescription') as $column) {
                        $safe = htmlspecialchars((string)$row[$column], ENT_QUOTES, 'UTF-8');
                        $data .= "<td>$safe</td>";
                    }
                    $data .= '</tr>';
                }
                $result->free();
            } catch (Throwable $e) {
                error_log('CarProduct query error: ' . $e->getMessage());
                $data .= "<tr><td colspan='4'>Unable to retrieve database products</td></tr>";
            }
        }
        $data .= '</table></div>';
        return $data;
    }

    // ------------------ lab 13 methods ------------------
    public function getContacts926() {
        $data = "<h3 class='section-heading'>Database Contacts</h3>";
        $data .= "<div class='table-scroll'><table class='data-table' border='1'>";
        $data .= '<tr><th>Contact Name</th><th>Department</th><th>Phone Number</th><th>Email Address</th></tr>';
        if (!($this->sqldb8 instanceof mysqli)) {
            $data .= "<tr><td colspan='4'>Database connection unavailable</td></tr>";
        } else {
            try {
                $result = $this->sqldb8->query('SELECT contactName, contactDepartment, contactPhone, contactEmail FROM ContactsTable');
                if ($result === false) { throw new RuntimeException('ContactsTable query failed'); }
                while ($row = $result->fetch_assoc()) {
                    $data .= '<tr>';
                    foreach (array('contactName', 'contactDepartment', 'contactPhone', 'contactEmail') as $column) {
                        $safe = htmlspecialchars((string)$row[$column], ENT_QUOTES, 'UTF-8');
                        $data .= "<td>$safe</td>";
                    }
                    $data .= '</tr>';
                }
                $result->free();
            } catch (Throwable $e) {
                error_log('ContactsTable query error: ' . $e->getMessage());
                $data .= "<tr><td colspan='4'>Unable to retrieve database contacts</td></tr>";
            }
        }
        $data .= '</table></div>';
        return $data;
    }

    // ------------------ lab 14 methods ------------------
    public function getFAQ452() {
        $data = "<h3 class='section-heading'>Database FAQ</h3>";
        $data .= "<div class='table-scroll'><table class='data-table' border='1'>";
        if (!($this->sqldb8 instanceof mysqli)) {
            $data .= "<tr><td colspan='2'>Database connection unavailable</td></tr>";
        } else {
            try {
                $result = $this->sqldb8->query('SELECT question, answer FROM FAQTable');
                if ($result === false) { throw new RuntimeException('FAQTable query failed'); }
                while ($row = $result->fetch_assoc()) {
                    $question = htmlspecialchars((string)$row['question'], ENT_QUOTES, 'UTF-8');
                    $answer = htmlspecialchars((string)$row['answer'], ENT_QUOTES, 'UTF-8');
                    $data .= "<tr><td><b>Question: </b>$question</td>";
                    $data .= "<td><b>Answer: </b>$answer</td></tr>";
                }
                $result->free();
            } catch (Throwable $e) {
                error_log('FAQTable query error: ' . $e->getMessage());
                $data .= "<tr><td colspan='2'>Unable to retrieve database FAQ</td></tr>";
            }
        }
        $data .= '</table></div>';
        return $data;
    }

    // ------------------ main page method ------------------
    public function getMain844() {
        $page = ucfirst($this->whichpage);
        $safePage = htmlspecialchars($page, ENT_QUOTES, 'UTF-8');
        $data = "<main class='main-content'>";
        $data .= "<h1 style='text-align:center'>The $safePage Page</h1>";
        if ($page === 'Home') {
            $data .= "<p class='intro'>Explore our featured pre-owned vehicles and find a car that fits your needs.</p>";
            $data .= $this->displaySpecials535();
        } else if ($page === 'Sales') {
            $data .= "<p class='intro'>Browse our current dealership inventory, loaded directly from our database.</p>";
            $data .= $this->getSqlProduct909();
        } else if ($page === 'Support') {
            $data .= $this->getFAQ452();
        } else if ($page === 'Contacts') {
            $data .= $this->getContacts926();
        } else {
            $data .= "<p>Error Unknown web page requested ($safePage)</p>";
        }
        $data .= '</main>';
        return $data;
    }
}

// ------------------ build web page #2 ------------------
$object925 = new Child209();
echo "<div class='site-shell'>";
$object925->getDatabase673();
print $object925->getHeader935($object925->name6, '#dbe9f3');
$object925->create_navbar_array();
$object925->setWhichPage();
print $object925->getNavBar457();
print $object925->getMain844();
print $object925->main_info925();
print $object925->getFooter732('#e9eef2');
$object925->closeDatabase463();
echo '</div>';
?>
</body>
</html>
<!-- Isaiah Dizon, CMP SCI CS192 Lab Web Page #2 -->
