use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;

Route::prefix('admin')->group(function() {
Route::get('videos', [VideoController::class, 'index']);
Route::get('videos/{id}', [VideoController::class, 'show']);
});