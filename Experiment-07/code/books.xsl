<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet xmlns:xsl="http://www.w3.org/1999/XSL/Transform" version="1.0">

<xsl:output method="html" indent="yes"/>

<xsl:template match="/">

<html>
<head>
<title>Library Books</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #e3f2fd, #ffffff);
    margin: 20px;
}

.container {
    width: 80%;
    margin: auto;
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    color: #2c3e50;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background-color: #3498db;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background-color: #f1f1f1;
}

.price {
    color: green;
    font-weight: bold;
}

.footer {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
    color: gray;
}
</style>

</head>

<body>
<div class="container">

<h2>📚 Library Book List</h2>

<table>
<tr>
    <th>Title</th>
    <th>Author</th>
    <th>Price (₹)</th>
</tr>

<xsl:for-each select="library/book">
<tr>
    <td><xsl:value-of select="title"/></td>
    <td><xsl:value-of select="author"/></td>
    <td class="price">
        <xsl:value-of select="price"/>
    </td>
</tr>
</xsl:for-each>

</table>

<div class="footer">
    Total Books: <xsl:value-of select="count(library/book)"/>
</div>

</div>
</body>

</html>

</xsl:template>

</xsl:stylesheet>
