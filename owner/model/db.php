<?php
class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "lost_and_found_db");
    }

    function getLostItems($conn, $table)
    {
        $sql = "SELECT * FROM $table";
        return $conn->query($sql);
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}
?>