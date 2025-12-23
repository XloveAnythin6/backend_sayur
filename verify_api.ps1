$baseUrl = "http://localhost:8000/api"

function Test-Endpoint {
    param($uri, $method, $body, $headers)
    echo "Testing $method $uri..."
    try {
        $params = @{ Uri = $uri; Method = $method; ErrorAction = 'Stop' }
        if ($body) { $params.Body = $body }
        if ($headers) { $params.Headers = $headers }
        
        $response = Invoke-RestMethod @params
        
        if ($response.status -eq $true) {
            echo "   [PASS] $($response.message)"
            return $response.data
        } else {
            echo "   [FAIL] $($response.message)"
            return $null
        }
    } catch {
        echo "   [ERROR] $_"
        return $null
    }
}

# 1. Register
$registerBody = @{
    username = "testuser_revis_$(Get-Random)"
    password = "password123"
    full_name = "Refactor User"
    role = "staff"
}
$userData = Test-Endpoint -uri "$baseUrl/auth/register" -method "Post" -body $registerBody

# 2. Login
$loginBody = @{
    username = $registerBody.username
    password = $registerBody.password
}
$loginData = Test-Endpoint -uri "$baseUrl/auth/login" -method "Post" -body $loginBody

if ($loginData) {
    $token = $loginData.access_token
    $headers = @{ Authorization = "Bearer $token" }
    echo "   Token acquired."
} else {
    echo "Aborting tests due to login failure."
    exit
}

# 3. User Profile
Test-Endpoint -uri "$baseUrl/user/profile" -method "Get" -headers $headers

# 4. Create Category
$catBody = @{ name = "New Category"; icon_path = "icon.png" }
$catData = Test-Endpoint -uri "$baseUrl/categories" -method "Post" -body $catBody -headers $headers

if ($catData) {
    $catId = $catData.id
}

# 5. Create Menu Item
if ($catId) {
    $menuBody = @{
        category_id = $catId
        name = "New Menu Item"
        description = "Test Description"
        price = 25000
        is_available = 1
    }
    Test-Endpoint -uri "$baseUrl/menus" -method "Post" -body $menuBody -headers $headers
}

# 6. List Menus
Test-Endpoint -uri "$baseUrl/menus" -method "Get" -headers $headers
