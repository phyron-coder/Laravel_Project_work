@extends('admin.layout.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/create.css') }}">
    <div class="main-form-container">
        <div class="form-header">
            <h2>Create Customers</h2>
        </div>

        <div class="form-card">
            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="field1">Fullname:</label>
                        <input type="text" id="field1" placeholder="Full Name...">
                    </div>
                    <div class="form-group">
                        <label for="field2">លេខកូដប្រតិទិន:</label>
                        <div class="input-with-icon">
                            <input type="text" id="field2" placeholder="បញ្ចូលលេខកូដប្រតិទិន">
                            <i class="barcode-icon">|||</i>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="field3">ប្រភព:</label>
                        <input type="text" id="field3" placeholder="ជ្រើសរើសប្រភព">
                    </div>
                    <div class="form-group">
                        <label for="field4">តម្លៃ:</label>
                        <input type="text" id="field4" placeholder="បញ្ចូលតម្លៃ">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="field5">ជំនួយកិច្ច:</label>
                        <input type="text" id="field5" placeholder="បញ្ចូលជំនួយកិច្ច">
                    </div>
                    <div class="form-group large-textarea">
                        <label for="field6">ការពន្យល់:</label>
                        <textarea id="field6" placeholder="បញ្ចូលការពិពណ៌នាប្រតិទិន"></textarea>
                    </div>
                </div>

                <div class="form-group file-upload-group">
                    <label for="file-upload">ឧបគមន៍ប្រតិទិន:</label>
                    <div class="file-input-wrapper">
                        <label class="custom-file-button" for="file-upload">Choose Files</label>
                        <span id="file-name">No file chosen</span>
                        <input type="file" id="file-upload" onchange="updateFileName(this)">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button">
                        <i class="fas fa-save"></i>
                        <span>រក្សាទុកប្រតិទិនវិភាគ</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const fileNameDisplay = document.getElementById('file-name');
            if (input.files.length > 0) {
                fileNameDisplay.textContent = input.files[0].name;
            } else {
                fileNameDisplay.textContent = 'No file chosen';
            }
        }
    </script>
@endsection