<x-app-layout>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

    <div class="py-12">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header">Create Contact</div>
                        <div class="card-body">
                            <form action="{{ route('contacts.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label>Name:</label>
                                    <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Email:</label>
                                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Phone:</label>
                                    <input type="number" name="phone" class="form-control" placeholder="Phone" value="{{ old('phone') }}">
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Address:</label>
                                    <textarea class="form-control" name="address" placeholder="Address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Gender:</label><br>
                                    <input type="radio" name="gender" value="Male"
                                        {{ old('gender') == 'Male' ? 'checked' : '' }}> Male
                                    <input type="radio" name="gender" value="Female"
                                        {{ old('gender') == 'Female' ? 'checked' : '' }}> Female
                                    <input type="radio" name="gender" value="Other"
                                        {{ old('gender') == 'Other' ? 'checked' : '' }}> Other
                                    @error('gender')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Interests:</label><br>
                                    <input type="checkbox" name="interests[]" value="Coding"
                                        {{ in_array('Coding', old('interests', [])) ? 'checked' : '' }}> Coding
                                    <input type="checkbox" name="interests[]" value="Reading"
                                        {{ in_array('Reading', old('interests', [])) ? 'checked' : '' }}> Reading
                                    <input type="checkbox" name="interests[]" value="Traveling"
                                        {{ in_array('Traveling', old('interests', [])) ? 'checked' : '' }}> Traveling
                                    @error('interests')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Skills:</label>
                                    <select name="skills[]" class="form-control" multiple>
                                        <option value="Laravel"
                                            {{ in_array('Laravel', old('skills', [])) ? 'selected' : '' }}>Laravel
                                        </option>
                                        <option value="CodeIgniter"
                                            {{ in_array('CodeIgniter', old('skills', [])) ? 'selected' : '' }}>CodeIgniter
                                        </option>
                                        <option value="React JS"
                                            {{ in_array('React JS', old('skills', [])) ? 'selected' : '' }}>React JS
                                        </option>
                                    </select>
                                    @error('skills')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Images:</label>
                                    <input type="file" name="images[]" class="form-control" multiple>
                                    @error('images')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-center gap-2">
                                    <div class="form-group text-center">
                                        <a href="{{ route('contacts.index') }}"
                                            class="btn btn-danger btn-submit">Cancel</a>
                                    </div>

                                    <div class="form-group text-center">
                                        <button class="btn btn-success btn-submit">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
