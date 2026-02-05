<x-app-layout>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

    <div class="py-12">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-header">Edit Contact</div>
                        <div class="card-body">
                            <form action="{{ route('contacts.update', $contact->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label>Name:</label>
                                    <input type="text" name="name" class="form-control" placeholder="Name" value="{{ $contact->name }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Email:</label>
                                    <input type="email" name="email" class="form-control" placeholder="Email" value="{{ $contact->email }}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Phone:</label>
                                    <input type="number" name="phone" class="form-control" placeholder="Phone" value="{{ $contact->phone }}">
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Address:</label>
                                    <textarea class="form-control" name="address" placeholder="Address">{{ $contact->address }}</textarea>
                                    @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Gender:</label><br>
                                    <input type="radio" name="gender" value="Male"
                                        {{ $contact->gender == 'Male' ? 'checked' : '' }}> Male
                                    <input type="radio" name="gender" value="Female"
                                        {{ $contact->gender == 'Female' ? 'checked' : '' }}> Female
                                    <input type="radio" name="gender" value="Other"
                                        {{ $contact->gender == 'Other' ? 'checked' : '' }}> Other
                                    @error('gender')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Interests:</label><br>
                                    <input type="checkbox" name="interests[]" value="Coding"
                                        {{ in_array('Coding', $contact->interests) ? 'checked' : '' }}> Coding
                                    <input type="checkbox" name="interests[]" value="Reading"
                                        {{ in_array('Reading', $contact->interests) ? 'checked' : '' }}> Reading
                                    <input type="checkbox" name="interests[]" value="Traveling"
                                        {{ in_array('Traveling', $contact->interests) ? 'checked' : '' }}> Traveling
                                    @error('interests')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Skills:</label>
                                    <select name="skills[]" class="form-control" multiple>
                                        <option value="Laravel"
                                            {{ in_array('Laravel', $contact->skills) ? 'selected' : '' }}>Laravel
                                        </option>
                                        <option value="CodeIgniter"
                                            {{ in_array('CodeIgniter', $contact->skills) ? 'selected' : '' }}>
                                            CodeIgniter</option>
                                        <option value="React JS"
                                            {{ in_array('React JS', $contact->skills) ? 'selected' : '' }}>React JS
                                        </option>
                                    </select>
                                    @error('skills')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group ">
                                    <label>Images:</label>
                                    <div class="d-flex">
                                        <input type="file" name="images[]" class="form-control" multiple>
                                        @if ($contact->images)
                                            <div>
                                                @foreach ($contact->images as $image)
                                                    <img src="/storage/{{ $image }}"
                                                        style="width: 50px; height: 50px; object-fit: cover;border-radius: 50%;">
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    @error('images')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-center gap-2" >
                                    <div class="form-group text-center">
                                        <a href="{{ route('contacts.index') }}" class="btn btn-danger btn-submit">Cancel</a>
                                    </div>

                                    <div class="form-group text-center">
                                        <button class="btn btn-success btn-submit">Update</button>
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
