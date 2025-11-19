<?

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employer extends Model {


    use HasFactory;

    protected $primaryKey = 'idEmployer';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idEmployer',
        'aboutUs',
        'tag',
        'ceo',
        'chro',
        'team',
        'headquarters',
        'revenue',
        'activeJobOffers',
    ];

    protected $casts = [
        'revenue' => 'float',
        'activeJobOffers' => 'int',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idEmployer', 'id');
    }

}