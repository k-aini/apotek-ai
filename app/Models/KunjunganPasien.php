namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KunjunganPasien extends Model
{
    protected $connection = 'sqlsrv_bill'; // Sesuaikan dengan koneksi database Anda
    protected $table = 'KUNJUNGANPASIEN';
}