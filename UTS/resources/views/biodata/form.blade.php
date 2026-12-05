<label for="nim">NIM</label>
<input type="text" id="nim" name="nim" placeholder="Contoh: 20230001" value="{{ old('nim', $biodata->nim ?? '') }}">
@error('nim') <small>{{ $message }}</small> @enderror

<label for="nama_lengkap">Nama Lengkap</label>
<input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Nama lengkap mahasiswa" value="{{ old('nama_lengkap', $biodata->nama_lengkap ?? '') }}">
@error('nama_lengkap') <small>{{ $message }}</small> @enderror

<label for="program_studi">Program Studi</label>
<select id="program_studi" name="program_studi">
    <option value="">-- Pilih --</option>
    @foreach (['Teknik_Komputer' => 'Teknik Komputer', 'Perhotelan' => 'Perhotelan', 'Akuntansi' => 'Akuntansi'] as $value => $label)
        <option value="{{ $value }}" {{ old('program_studi', $biodata->program_studi ?? '') == $value ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
</select>
@error('program_studi') <small>{{ $message }}</small> @enderror

<label>Jenis Kelamin</label>
<input type="radio" id="jk-l" name="jenis_kelamin" value="L" {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'L' ? 'checked' : '' }}>
<label for="jk-l" style="display:inline;margin:0 16px 0 2px;font-weight:400">Laki-laki</label>
<input type="radio" id="jk-p" name="jenis_kelamin" value="P" {{ old('jenis_kelamin', $biodata->jenis_kelamin ?? '') == 'P' ? 'checked' : '' }}>
<label for="jk-p" style="display:inline;margin:0 0 0 2px;font-weight:400">Perempuan</label>
@error('jenis_kelamin') <br><small>{{ $message }}</small> @enderror

<label for="tanggal_lahir">Tanggal Lahir</label>
<input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $biodata->tanggal_lahir ?? '') }}">
@error('tanggal_lahir') <small>{{ $message }}</small> @enderror

<label for="no_hp">No. HP</label>
<input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" value="{{ old('no_hp', $biodata->no_hp ?? '') }}">
@error('no_hp') <small>{{ $message }}</small> @enderror

<label for="alamat">Alamat</label>
<textarea id="alamat" name="alamat" placeholder="Alamat lengkap">{{ old('alamat', $biodata->alamat ?? '') }}</textarea>
@error('alamat') <small>{{ $message }}</small> @enderror

<label for="foto">Foto Profil</label>
@if (!empty($biodata->foto))
    <img src="{{ asset('storage/' . $biodata->foto) }}" alt="Foto saat ini" class="thumb" style="margin-bottom:8px">
@endif
<input type="file" id="foto" name="foto" accept="image/*">
@error('foto') <small>{{ $message }}</small> @enderror

<div class="form-actions">
    <button type="submit">Simpan</button>
    <a href="/biodata" class="btn-ghost">Batal</a>
</div>
