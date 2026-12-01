try {

    $result = mysqli_query($conn, $sql);

    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

    http_response_code(200);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );

} catch (mysqli_sql_exception $e) {

    http_response_code(500);

    echo json_encode(
        ["error" => $e->getMessage()],
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );

}
