<label class="check"><input type="checkbox" name="<?= $name ?>" value="1" <?= (App\Core\Session::hasOld() ? old($name) : ($row[$name] ?? 1)) ? 'checked' : '' ?>> <?= e($label) ?></label>
