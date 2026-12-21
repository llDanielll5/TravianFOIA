function Get-FoiaWorldProfile([string]$World) {
    if ($World -eq 'Chronicles') {
        return @{ Name = 'chronicles'; Directory = '.mysql-local/chronicles'; Mysql = 3319; Redis = 6399; Path = 'chronicles/'; Radius = 35; InitialId = 10002 }
    }
    if ($World -eq 'Classic') {
        return @{ Name = 'classic'; Directory = '.mysql-local'; Mysql = 3309; Redis = 6389; Path = ''; Radius = 50; InitialId = 10001 }
    }
    if ($World -cmatch '^war-([1-9]|1[0-9]|20)$') {
        $number = [int]$Matches[1]
        return @{ Name = $World; Directory = ".mysql-local/worlds/$World"; Mysql = (3319 + $number); Redis = (6399 + $number); Path = "$World/"; Radius = 35; InitialId = (10002 + $number) }
    }
    throw 'Identificador de mundo invalido.'
}

function Test-FoiaPort([int]$Port) {
    $socket = New-Object System.Net.Sockets.TcpClient
    try {
        $socket.Connect('127.0.0.1', $Port)
        return $true
    } catch [System.Net.Sockets.SocketException] {
        return $false
    } finally {
        $socket.Dispose()
    }
}
