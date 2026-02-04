<x-app-layout>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

    <div class="py-12">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            Contacts
                            <a href="{{ route('contacts.create') }}" class="btn btn-primary float-right">Create
                                Contact</a>
                        </div>

                        <div class="card-body">
                            <table class="table table-bordered text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Images</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Gender</th>
                                    <th>Interests</th>
                                    <th>Skills</th>
                                    <th width="200px">Action</th>
                                </tr>
                                @foreach ($contacts as $contact)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($contact->images)
                                                @foreach ($contact->images as $image)
                                                    <img src="/storage/{{ $image }}"
                                                        style="border-radius: 50%; width:70px; height:55px;object-fit: cover;">
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>{{ $contact->name }}</td>
                                        <td>{{ $contact->email }}</td>
                                        <td>{{ $contact->phone }}</td>
                                        <td>{{ $contact->address }}</td>
                                        <td>{{ $contact->gender }}</td>
                                        <td>
                                            @foreach ($contact->interests as $interest)
                                                <span>{{ $interest }},</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @foreach ($contact->skills as $skill)
                                                <span>{{ $skill }},</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST">
                                                <a class="btn btn-primary"
                                                    href="{{ route('contacts.edit', $contact->id) }}">Edit</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>