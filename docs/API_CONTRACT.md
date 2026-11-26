# Amar Dokan API Contract

## API Prefix
/api/v1

## Standard Success Response

{
    "success": true,
    "message": "Success",
    "data": {}
}

## Standard Error Response

{
    "success": false,
    "message": "Error message",
    "errors": {}
}

## HTTP Status Codes

200 - Success
201 - Created
400 - Bad Request
401 - Unauthorized
403 - Forbidden
404 - Not Found
409 - Conflict
422 - Validation Error
500 - Internal Server Error