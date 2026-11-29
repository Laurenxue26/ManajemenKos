Set WshShell = CreateObject("WScript.Shell")

WshShell.CurrentDirectory = "D:\xampp\htdocs\manajemen-kos"

WshShell.Run """D:\xampp\php\php.exe"" artisan schedule:run", 0, False
