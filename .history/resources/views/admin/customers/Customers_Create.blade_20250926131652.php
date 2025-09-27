@extends('admin.layout.app')

{{-- @section('content')
<link rel="stylesheet" href="{{ asset('css/customers/create.css') }}">
<div class="main-form-container">
    <div class="form-header">
        <h2>Create Customers</h2>
    </div>

    <div class="form-card">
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
@endsection --}}

@section('content')
    <link rel="stylesheet" href="{{ asset('css/customers/create.css') }}">
    <div class="container-fluid">
        <div class="form-header">
            <h3><i class="fas fa-plus-circle me-2"></i>Create Customers</h3>
        </div>

        <div class="card">
            <form id="createProductForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="productName">Fullname :</label>
                            <input type="text" class="form-control shadow-none" id="productName"
                                placeholder="Enter product name" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="productCode">Email :</label>
                            <div class="input-with-icon">
                                <input type="text" class="form-control shadow-none" id="productCode"
                                    placeholder="បញ្ចូលលេខកូដផលិតផល">
                                <i class="fas fa-barcode input-icon" title="Scan Barcode"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="category">Phone Number :</label>
                            <select class="form-control shadow-none" id="category" required>
                                <option value="">ជ្រើសរើសប្រភេទ</option>
                                <option value="electronics">អេឡិចត្រូនិក</option>
                                <option value="clothing">សម្លៀកបំពាក់</option>
                                <option value="home">ផ្ទះបាយ</option>
                                <option value="books">សៀវភៅ</option>
                                <option value="sports">កីឡា</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="price">តម្លៃ:</label>
                            <input type="number" class="form-control shadow-none" id="price" placeholder="បញ្ចូលតម្លៃ"
                                step="0.01" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="stock">ចំនួនស្តុក:</label>
                            <input type="number" class="form-control shadow-none" id="stock" placeholder="បញ្ចូលចំនួនស្តុក"
                                required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="description">ការពិពណ៌នា:</label>
                            <textarea class="form-control shadow-none" id="description" rows="3"
                                placeholder="បញ្ចូលការពិពណ៌នាផលិតផល"></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="productImage">រូបភាពផលិតផល:</label>
                    <input type="file" class="form-control shadow-none" id="productImage" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>រក្សាទុកផលិតផល
                </button>
            </form>
        </div>
        <div class="card mt-3"> {{-- Wrap table in a card for consistent styling --}}
            <div class="table-responsive">
                <table class="product-list-table">
                    <thead>
                        <tr>
                            <th>លេខកូដ</th>
                            <th>ឈ្មោះផលិតផល</th>
                            <th>ប្រភេទ</th>
                            <th>តម្លៃ</th>
                            <th>ចំនួនស្តុក</th>
                            <th width="150px">សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-label="លេខកូដ">001</td>
                            <td data-label="ឈ្មោះផលិតផល">ទូរស័ព្ទចល័ត</td>
                            <td data-label="ប្រភេទ">អេឡិចត្រូនិក</td>
                            <td data-label="តម្លៃ">250.00</td>
                            <td data-label="ចំនួនស្តុក">50</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">002</td>
                            <td data-label="ឈ្មោះផលិតផល">កុំព្យូទ័រយួរដៃ</td>
                            <td data-label="ប្រភេទ">អេឡិចត្រូនិក</td>
                            <td data-label="តម្លៃ">800.00</td>
                            <td data-label="ចំនួនស្តុក">20</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">003</td>
                            <td data-label="ឈ្មោះផលិតផល">អាវយឺត</td>
                            <td data-label="ប្រភេទ">សម្លៀកបំពាក់</td>
                            <td data-label="តម្លៃ">15.00</td>
                            <td data-label="ចំនួនស្តុក">150</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">004</td>
                            <td data-label="ឈ្មោះផលិតផល">ស្បែកជើងកីឡា</td>
                            <td data-label="ប្រភេទ">សម្លៀកបំពាក់</td>
                            <td data-label="តម្លៃ">45.00</td>
                            <td data-label="ចំនួនស្តុក">80</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">005</td>
                            <td data-label="ឈ្មោះផលិតផល">សៀវភៅប្រវត្តិសាស្ត្រ</td>
                            <td data-label="ប្រភេទ">សៀវភៅ</td>
                            <td data-label="តម្លៃ">20.00</td>
                            <td data-label="ចំនួនស្តុក">100</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">006</td>
                            <td data-label="ឈ្មោះផលិតផល">កាសស្តាប់ត្រចៀក</td>
                            <td data-label="ប្រភេទ">គ្រឿងបន្លាស់</td>
                            <td data-label="តម្លៃ">30.00</td>
                            <td data-label="ចំនួនស្តុក">200</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">007</td>
                            <td data-label="ឈ្មោះផលិតផល">ម៉ាស៊ីនបោកគក់</td>
                            <td data-label="ប្រភេទ">ផ្ទះបាយ</td>
                            <td data-label="តម្លៃ">350.00</td>
                            <td data-label="ចំនួនស្តុក">10</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">008</td>
                            <td data-label="ឈ្មោះផលិតផល">ទូរទស្សន៍ឆ្លាតវៃ</td>
                            <td data-label="ប្រភេទ">អេឡិចត្រូនិក</td>
                            <td data-label="តម្លៃ">600.00</td>
                            <td data-label="ចំនួនស្តុក">30</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">009</td>
                            <td data-label="ឈ្មោះផលិតផល">កាបូបស្ពាយ</td>
                            <td data-label="ប្រភេទ">សម្លៀកបំពាក់</td>
                            <td data-label="តម្លៃ">25.00</td>
                            <td data-label="ចំនួនស្តុក">180</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td data-label="លេខកូដ">010</td>
                            <td data-label="ឈ្មោះផលិតផល">ឧបករណ៍ហាត់ប្រាណ</td>
                            <td data-label="ប្រភេទ">កីឡា</td>
                            <td data-label="តម្លៃ">120.00</td>
                            <td data-label="ចំនួនស្តុក">40</td>
                            <td data-label="សកម្មភាព" class="actions">
                                <button class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>


    </div>

@endsection