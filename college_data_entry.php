<?php
echo view('admin/header');
?>
<body>
    <?php
    echo view('admin/top');
    echo view('admin/sidebar');
    ?>

    <main id="main" class="main">
        <div class="pagetitle">
            <h1>College Data Entry Form</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('cp_admin/dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">College Data Entry Form</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title" id="cardTitle">
                                <?php echo isset($college) ? 'Update' : 'Add'; ?> College - Basic Information
                            </h5>

                            <!-- Tabs -->
                            <ul class="nav nav-tabs" id="collegeTabs">
                                <li class="nav-item">
                                    <a class="nav-link active"
                                       id="basic-tab"
                                       data-bs-toggle="tab"
                                       href="#basic"
                                       data-title="Basic Information">
                                        Basic
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo !isset($college) ? 'disabled' : ''; ?>"
                                       id="images-tab"
                                       href="#images"
                                       data-title="Images & Videos"
                                       data-section="images"
                                       <?php echo !isset($college) ? 'data-disabled="true"' : ''; ?>>
                                        Images & Videos
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo !isset($college) ? 'disabled' : ''; ?>"
                                       id="news-tab"
                                       href="#news"
                                       data-title="College News"
                                       data-section="news"
                                       <?php echo !isset($college) ? 'data-disabled="true"' : ''; ?>>
                                        College News
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo !isset($college) ? 'disabled' : ''; ?>"
                                       id="whatsnew-tab"
                                       href="#whatsnew"
                                       data-title="What's New"
                                       data-section="whatsnew"
                                       <?php echo !isset($college) ? 'data-disabled="true"' : ''; ?>>
                                        What's New
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo !isset($college) ? 'disabled' : ''; ?>"
                                       id="courses-tab"
                                       href="#courses"
                                       data-title="Courses and Fees"
                                       data-section="courses"
                                       <?php echo !isset($college) ? 'data-disabled="true"' : ''; ?>>
                                        Courses and Fees
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- Basic Information Tab -->
                                <div class="tab-pane fade show active" id="basic">
                                    <form id="basicForm" class="row g-3" enctype="multipart/form-data">

                                        <input type="hidden" name="college_id" id="college_id" 
                                               value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">

                                        <div class="col-md-6">
                                            <label class="form-label">College Name <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" placeholder="Enter College Name" 
                                                   name="college_name" id="college_name" required
                                                   value="<?php echo isset($college['college_name']) ? $college['college_name'] : ''; ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Title <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" placeholder="Enter Title" 
                                                   name="title" id="title" required
                                                   value="<?php echo isset($college['title']) ? $college['title'] : ''; ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Home Page Image <span style="color: red;">*</span></label>
                                            <input type="file" class="form-control" name="home_image" 
                                                   id="home_image" accept="image/*" 
                                                   <?php echo !isset($college) ? 'required' : ''; ?>>
                                            <small class="text-muted">Leave empty to keep existing image</small>
                                        </div>

                                        <?php if (isset($college) && !empty($college['home_image'])) { ?>
                                            <div class="col-md-6">
                                                <label class="form-label">Current Home Page Image</label>
                                                <div class="mt-2">
                                                    <a href="<?php echo base_url() . $college['home_image'] ?>" target="_blank">
                                                        <img src="<?php echo base_url() . $college['home_image'] ?>" height="100" alt="Home Image">
                                                    </a>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <div class="col-md-6">
                                            <label class="form-label">Logo <span style="color: red;">*</span></label>
                                            <input type="file" class="form-control" name="logo" 
                                                   id="logo" accept="image/*"
                                                   <?php echo !isset($college) ? 'required' : ''; ?>>
                                            <small class="text-muted">Leave empty to keep existing logo</small>
                                        </div>

                                        <?php if (isset($college) && !empty($college['logo'])) { ?>
                                            <div class="col-md-6">
                                                <label class="form-label">Current Logo</label>
                                                <div class="mt-2">
                                                    <a href="<?php echo base_url() . $college['logo'] ?>" target="_blank">
                                                        <img src="<?php echo base_url() . $college['logo'] ?>" height="100" alt="Logo">
                                                    </a>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <div class="col-md-6">
                                            <label class="form-label">College Website URL <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" placeholder="Enter College Website URL" 
                                                   name="college_website_url" id="college_website_url" required
                                                   value="<?php echo isset($college['college_website_url']) ? $college['college_website_url'] : ''; ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Brochure <span style="color: red;">*</span></label>
                                            <input type="file" class="form-control" name="brochure" 
                                                   id="brochure" accept=".pdf,.doc,.docx"
                                                   <?php echo !isset($college) ? 'required' : ''; ?>>
                                            <small class="text-muted">Leave empty to keep existing brochure</small>
                                        </div>

                                        <?php if (isset($college) && !empty($college['brochure'])) { ?>
                                            <div class="col-md-6">
                                                <label class="form-label">Current Brochure</label>
                                                <div class="mt-2">
                                                    <a href="<?php echo base_url() . $college['brochure'] ?>" target="_blank" class="btn btn-sm btn-info">
                                                        <i class="bi bi-file-pdf"></i> View Brochure
                                                    </a>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <div class="col-md-6">
                                            <label class="form-label">Is Featured? <span style="color: red;">*</span></label>
                                            <select class="form-select" name="is_featured" id="is_featured" required>
                                                <option value="">Select...</option>
                                                <option value="0" <?php echo isset($college['is_featured']) && $college['is_featured'] == 0 ? 'selected' : ''; ?>>No</option>
                                                <option value="1" <?php echo isset($college['is_featured']) && $college['is_featured'] == 1 ? 'selected' : ''; ?>>Yes</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Location <span style="color: red;">*</span></label>
                                            <select class="form-select" name="location_id" id="location_id" required>
                                                <option value="">Select...</option>
                                                <?php
                                                if (!empty($locations)) {
                                                    foreach ($locations as $location) {
                                                        ?>
                                                        <option value="<?php echo $location['id']; ?>" 
                                                                <?php echo isset($college['location_id']) && $college['location_id'] == $location['id'] ? 'selected' : ''; ?>>
                                                                    <?php echo $location['title']; ?>
                                                        </option>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary" id="basicSaveBtn">
                                                <?php echo isset($college) ? 'Update & Next' : 'Save & Next'; ?>
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Images & Videos Tab -->
                                <div class="tab-pane fade" id="images">
                                    <!-- Section Header -->
                                    <div class="mb-5 pb-5 border-bottom">
                                        <h6 class="mb-3">Section Title and Description (Added Once)</h6>
                                        <form id="sectionHeaderForm" class="row g-3" data-section="images">
                                            <input type="hidden" name="college_id" value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                            <input type="hidden" name="section_type" value="images">
                                            <input type="hidden" name="edit_header_id" value="">

                                            <div class="col-md-12">
                                                <label class="form-label">Section Title <span style="color: red;">*</span></label>
                                                <input type="text" class="form-control header-title" placeholder="Enter Section Title" required>
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label">Section Description</label>
                                                <textarea class="form-control editor-header" placeholder="Enter Description (Optional)" style="height: 150px;"></textarea>
                                            </div>

                                            <div class="col-12">
                                                <button type="submit" class="btn btn-success header-submit-btn">Save Section Header</button>
                                                <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Images & Videos Form -->
                                    <form id="imagesForm" class="row g-3" enctype="multipart/form-data">

                                        <input type="hidden" name="college_id" 
                                               value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                        <input type="hidden" name="edit_media_id" value="">

                                        <div class="col-md-6">
                                            <label class="form-label">Gallery Group <span style="color: red;">*</span></label>
                                            <select class="form-select" name="gallery_group_id" required>
                                                <option value="">Select...</option>
                                                <?php
                                                if (!empty($gallery_groups)) {
                                                    foreach ($gallery_groups as $gallery_group) {
                                                        ?>
                                                        <option value="<?php echo $gallery_group['id']; ?>">
                                                            <?php echo $gallery_group['title']; ?>
                                                        </option>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Type <span style="color: red;">*</span></label>
                                            <select class="form-select media-type" name="type" required>
                                                <option value="image">Image</option>
                                                <option value="video">Video</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 media-file-div">
                                            <label class="form-label">Image <span class="text-danger">*</span></label>
                                            <input type="file" class="form-control media-file" name="image" accept="image/*" required>
                                        </div>

                                        <div class="col-md-6 media-video-div" style="display:none;">
                                            <label class="form-label">YouTube Link <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control media-video" name="video_url" 
                                                   placeholder="https://www.youtube.com/watch?v=XXXXXXXXXXX">
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-info">Save Media</button>
                                            <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                        </div>
                                    </form>

                                    <!-- Media Gallery List -->
                                    <div id="mediaGalleryContainer" class="mt-5">
                                        <h6>Media Gallery</h6>
                                        <div id="mediaList" class="row mt-3"></div>
                                    </div>
                                </div>
                                
                                <!-- College News Tab -->
                                <div class="tab-pane fade" id="news">
                                    <!-- Section Header -->
                                    <div class="mb-5 pb-5 border-bottom">
                                        <h6 class="mb-3">Section Title and Description (Added Once)</h6>
                                        <form id="sectionHeaderForm" class="row g-3" data-section="news">
                                            <input type="hidden" name="college_id" value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                            <input type="hidden" name="section_type" value="news">
                                            <input type="hidden" name="edit_header_id" value="">

                                            <div class="col-md-12">
                                                <label class="form-label">Section Title <span style="color: red;">*</span></label>
                                                <input type="text" class="form-control header-title" placeholder="Enter Section Title" required>
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label">Section Description</label>
                                                <textarea class="form-control editor-header" placeholder="Enter Description (Optional)" style="height: 150px;"></textarea>
                                            </div>

                                            <div class="col-12">
                                                <button type="submit" class="btn btn-success header-submit-btn">Save Section Header</button>
                                                <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- News Form -->
                                    <form id="newsForm" class="row g-3" enctype="multipart/form-data">
                                        <input type="hidden" name="college_id" 
                                               value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                        <input type="hidden" name="edit_news_id" value="">

                                        <div class="col-md-12">
                                            <label class="form-label">News Author <span style="color: red;">*</span></label>
                                            <select class="form-select" name="news_author_id" required>
                                                <option value="">Select...</option>
                                                <?php if(!empty($news_authors)){ 
                                                    foreach($news_authors as $news_author){ ?>
                                                    <option value="<?php echo $news_author['id']; ?>">
                                                        <?php echo $news_author['name']; ?>
                                                    </option>
                                                    <?php } 
                                                } ?>
                                            </select>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Title <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" placeholder="Enter News Title" 
                                                   name="news_item_title" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Image</label>
                                            <input type="file" class="form-control" name="news_image" accept="image/*">
                                            <small class="text-muted">Leave empty to keep existing image</small>
                                        </div>

                                        <div class="col-md-6" id="currentNewsImageDiv" style="display:none;">
                                            <label class="form-label">Current Image</label>
                                            <div class="mt-2">
                                                <a href="#" id="currentNewsImageLink" target="_blank">
                                                    <img id="currentNewsImage" src="" height="100" alt="News Image">
                                                </a>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Description <span style="color: red;">*</span></label>
                                            <textarea class="form-control editor-news-item" placeholder="Enter Description" required style="height: 100px;"></textarea>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-info">Add News</button>
                                            <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                        </div>
                                    </form>

                                    <!-- News List -->
                                    <div id="newsListContainer" class="mt-5">
                                        <h6>College News</h6>
                                        <div id="newsList" class="row mt-3"></div>
                                    </div>
                                </div>

                                <!-- What's New Tab -->
                                <div class="tab-pane fade" id="whatsnew">
                                    <!-- Section Header -->
                                    <div class="mb-5 pb-5 border-bottom">
                                        <h6 class="mb-3">Section Title and Description (Added Once)</h6>
                                        <form id="sectionHeaderForm" class="row g-3" data-section="whatsnew">
                                            <input type="hidden" name="college_id" value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                            <input type="hidden" name="section_type" value="whatsnew">
                                            <input type="hidden" name="edit_header_id" value="">

                                            <div class="col-md-12">
                                                <label class="form-label">Section Title <span style="color: red;">*</span></label>
                                                <input type="text" class="form-control header-title" placeholder="Enter Section Title" required>
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label">Section Description</label>
                                                <textarea class="form-control editor-header" placeholder="Enter Description (Optional)" style="height: 150px;"></textarea>
                                            </div>

                                            <div class="col-12">
                                                <button type="submit" class="btn btn-success header-submit-btn">Save Section Header</button>
                                                <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- What's New Form -->
                                    <form id="whatsnewForm" class="row g-3">
                                        <input type="hidden" name="college_id" 
                                               value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                        <input type="hidden" name="edit_whatsnew_id" value="">

                                        <div class="col-md-12">
                                            <label class="form-label">Course <span style="color: red;">*</span></label>
                                            <select class="form-select" name="course_id" required>
                                                <option value="">Select...</option>
                                                <option value="0">All</option>
                                                <?php if(!empty($courses)){ 
                                                    foreach($courses as $course){ ?>
                                                    <option value="<?php echo $course['id']; ?>">
                                                        <?php echo $course['title']; ?>
                                                    </option>
                                                    <?php } 
                                                } ?>
                                            </select>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Description <span style="color: red;">*</span></label>
                                            <textarea class="form-control editor-whatsnew-item" placeholder="Enter Description" required style="height: 100px;"></textarea>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-info">Add What's New</button>
                                            <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                        </div>
                                    </form>

                                    <!-- What's New List -->
                                    <div id="whatsnewListContainer" class="mt-5">
                                        <h6>What's New</h6>
                                        <div id="whatsnewList" class="row mt-3"></div>
                                    </div>
                                </div>

                                <!-- Courses and Fees Tab -->
                                <div class="tab-pane fade" id="courses">
                                    <!-- Section Header -->
                                    <div class="mb-5 pb-5 border-bottom">
                                        <h6 class="mb-3">Section Title and Description (Added Once)</h6>
                                        <form id="sectionHeaderForm" class="row g-3" data-section="courses">
                                            <input type="hidden" name="college_id" value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                            <input type="hidden" name="section_type" value="courses">
                                            <input type="hidden" name="edit_header_id" value="">

                                            <div class="col-md-12">
                                                <label class="form-label">Section Title <span style="color: red;">*</span></label>
                                                <input type="text" class="form-control header-title" placeholder="Enter Section Title" required>
                                            </div>

                                            <div class="col-md-12">
                                                <label class="form-label">Section Description</label>
                                                <textarea class="form-control editor-header" placeholder="Enter Description (Optional)" style="height: 150px;"></textarea>
                                            </div>

                                            <div class="col-12">
                                                <button type="submit" class="btn btn-success header-submit-btn">Save Section Header</button>
                                                <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Courses and Fees Form -->
                                    <form id="coursesForm" class="row g-3">
                                        <input type="hidden" name="college_id" 
                                               value="<?php echo isset($college['id']) ? $college['id'] : ''; ?>">
                                        <input type="hidden" name="edit_course_id" value="">

                                        <div class="col-md-12">
                                            <label class="form-label">Course Name <span style="color: red;">*</span></label>
                                            <select class="form-select" name="course_id" required>
                                                <option value="">Select Course...</option>
                                                <?php if(!empty($courses)){ 
                                                    foreach($courses as $course){ ?>
                                                    <option value="<?php echo $course['id']; ?>">
                                                        <?php echo $course['title']; ?>
                                                    </option>
                                                    <?php } 
                                                } ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Tuition Fees <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" placeholder="Enter Fees (e.g., 1.8 L - 6 L)" 
                                                   name="tuition_fees" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Eligibility (Graduation) <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" placeholder="Enter Graduation Requirement (e.g., 50-55%)" 
                                                   name="eligibility_graduation" required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Eligibility (Exams)</label>
                                            <select class="form-select" id="coursesEligibilityExams" name="eligibility_exams[]" multiple>
                                                <option value="CAT">CAT</option>
                                                <option value="XAT">XAT</option>
                                                <option value="MAT">MAT</option>
                                                <option value="CMAT">CMAT</option>
                                                <option value="ATMA">ATMA</option>
                                                <option value="GMAT">GMAT</option>
                                                <option value="GRE">GRE</option>
                                                <option value="NMAT">NMAT</option>
                                                <option value="SNAP">SNAP</option>
                                                <option value="CUET PG">CUET PG</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-info">Add Course</button>
                                            <button type="reset" class="btn btn-secondary ms-2">Clear</button>
                                        </div>
                                    </form>

                                    <!-- Courses and Fees List -->
                                    <div id="coursesListContainer" class="mt-5">
                                        <h6>Courses and Fees</h6>
                                        <div id="coursesList" class="row mt-3"></div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php echo view('admin/footer') ?>

    <!-- Summernote CSS and JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // College Form JavaScript
        class CollegeForm {
            constructor() {
                this.collegeId = document.getElementById('college_id').value || null;
                this.baseUrl = '<?php echo base_url(); ?>';
                this.isEditMode = !!this.collegeId;
                this.init();
            }

            init() {
                this.setupEventListeners();

                // If editing, enable all tabs and load data
                if (this.isEditMode) {
                    this.enableAllTabs();
                    this.loadAllSectionHeaders();
                    this.loadMediaGallery();
                    this.loadNewsGallery();
                    this.loadWhatsNewGallery();
                    this.loadCoursesList();
                }
            }

            setupEventListeners() {
                // Tab switching
                document.querySelectorAll('#collegeTabs .nav-link').forEach(tab => {
                    tab.addEventListener('click', (e) => this.onTabClick(e));
                    tab.addEventListener('shown.bs.tab', (e) => this.onTabSwitch(e));
                });

                // Form submissions
                document.getElementById('basicForm').addEventListener('submit', (e) => this.handleBasicFormSubmit(e));
                
                // All section header forms
                document.querySelectorAll('#sectionHeaderForm').forEach(form => {
                    form.addEventListener('submit', (e) => this.handleSectionHeaderSubmit(e));
                });

                // Images & Videos
                document.getElementById('imagesForm').addEventListener('submit', (e) => this.handleImagesFormSubmit(e));

                // News
                document.getElementById('newsForm')?.addEventListener('submit', (e) => this.handleNewsFormSubmit(e));

                // What's New
                document.getElementById('whatsnewForm')?.addEventListener('submit', (e) => this.handleWhatsNewFormSubmit(e));

                // Courses
                document.getElementById('coursesForm')?.addEventListener('submit', (e) => this.handleCoursesFormSubmit(e));
                document.getElementById('coursesForm')?.addEventListener('reset', () => {
                    $('#coursesEligibilityExams').val(null).trigger('change');
                });

                // Media type change
                document.querySelector('.media-type').addEventListener('change', (e) => this.handleMediaTypeChange(e));
    
                // Initialize Summernote for all editors
                setTimeout(() => {
                    document.querySelectorAll('.editor-header').forEach(editor => {
                        $(editor).summernote({
                            height: 300,
                            placeholder: 'Write content here...',
                            toolbar: [
                                ['style', ['style']],
                                ['font', ['bold', 'italic', 'underline', 'clear']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['view', ['fullscreen', 'codeview']]
                            ]
                        });
                    });

                    this.initSummernote('.editor-news-item');
                    this.initSummernote('.editor-whatsnew-item');
                    this.initCoursesExamsSelect();
                }, 100);
            }

            initCoursesExamsSelect() {
                const examsSelect = document.getElementById('coursesEligibilityExams');
                if (!examsSelect) return;

                $(examsSelect).select2({
                    placeholder: 'Select Exams',
                    allowClear: true,
                    width: '100%'
                });
            }

            initSummernote(selector) {
                $(selector).summernote({
                    height: 300,
                    placeholder: 'Write full content here...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
                });
            }

            onTabClick(e) {
                if (e.currentTarget.getAttribute('data-disabled') === 'true' || e.currentTarget.classList.contains('disabled')) {
                    e.preventDefault();
                    this.showAlert('Please complete the basic information first', 'warning');
                }
            }

            onTabSwitch(e) {
                const action = this.isEditMode ? 'Update' : 'Add';
                const title = e.target.getAttribute('data-title');
                document.getElementById('cardTitle').innerHTML = `${action} College - ${title}`;
            }

            handleBasicFormSubmit(e) {
                e.preventDefault();

                if (!this.validateBasicForm()) {
                    return;
                }

                const formData = new FormData(document.getElementById('basicForm'));
                const submitBtn = document.getElementById('basicSaveBtn');

                this.setButtonLoading(submitBtn, true);

                fetch('<?php echo base_url('cp_admin/save_basic_info'); ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(res => {
                    if (res.status) {
                        this.collegeId = res.college_id;
                        this.isEditMode = true;

                        // Update all hidden fields
                        document.getElementById('college_id').value = this.collegeId;
                        document.querySelectorAll('#sectionHeaderForm, #imagesForm, #newsForm, #whatsnewForm, #coursesForm').forEach(form => {
                            const collegeIdField = form.querySelector('input[name="college_id"]');
                            if (collegeIdField) collegeIdField.value = this.collegeId;
                        });

                        document.getElementById('basicSaveBtn').innerHTML = 'Update & Next';

                        // Clear file inputs
                        document.getElementById('home_image').value = '';
                        document.getElementById('logo').value = '';
                        document.getElementById('brochure').value = '';

                        // Remove required from file fields
                        document.getElementById('home_image').required = false;
                        document.getElementById('logo').required = false;
                        document.getElementById('brochure').required = false;

                        this.enableAllTabs();
                        this.showAlert('College information saved successfully!', 'success');

                        setTimeout(() => {
                            const imagesTab = new bootstrap.Tab(document.getElementById('images-tab'));
                            imagesTab.show();
                        }, 500);

                    } else {
                        this.showAlert(res.message || 'Error saving college information', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.showAlert('An error occurred while saving', 'danger');
                })
                .finally(() => {
                    this.setButtonLoading(submitBtn, false);
                });
            }

            // SECTION HEADER METHODS
            handleSectionHeaderSubmit(e) {
                e.preventDefault();
                
                const form = e.target;
                const sectionType = form.querySelector('input[name="section_type"]').value;
                const title = form.querySelector('.header-title').value;
                const description = form.querySelector('.editor-header').value;

                if (!title) {
                    this.showAlert('Section title is required', 'danger');
                    return;
                }

                const formData = new FormData(form);
                const submitBtn = form.querySelector('.header-submit-btn');

                this.setButtonLoading(submitBtn, true);

                fetch('<?php echo base_url('cp_admin/save_section_header'); ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        this.showAlert('Section header saved successfully!', 'success');
                        form.reset();
                        form.querySelector('.editor-header').summernote('reset');
                    } else {
                        this.showAlert(res.message || 'Error saving', 'danger');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    this.showAlert('An error occurred', 'danger');
                })
                .finally(() => this.setButtonLoading(submitBtn, false));
            }

            loadAllSectionHeaders() {
                if (!this.collegeId) return;
                
                ['images', 'news', 'whatsnew', 'courses'].forEach(section => {
                    this.loadSectionHeader(section);
                });
            }

            loadSectionHeader(section) {
                fetch(`<?php echo base_url('cp_admin/get_section_header'); ?>/${this.collegeId}/${section}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status && res.header) {
                        const form = document.querySelector(`#sectionHeaderForm[data-section="${section}"]`);
                        if (form) {
                            form.querySelector('.header-title').value = res.header.title || '';
                            form.querySelector('.editor-header').summernote('code', res.header.description || '');
                            form.querySelector('input[name="edit_header_id"]').value = res.header.id;
                        }
                    }
                });
            }

            // IMAGES & VIDEOS
            handleImagesFormSubmit(e) {
                e.preventDefault();
                if (!this.validateImagesForm()) return;

                const formData = new FormData(document.getElementById('imagesForm'));
                const submitBtn = document.querySelector('#imagesForm button[type="submit"]');
                const editMediaId = document.querySelector('#imagesForm input[name="edit_media_id"]').value;

                this.setButtonLoading(submitBtn, true);

                fetch('<?php echo base_url('cp_admin/save_college_media'); ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        const message = editMediaId ? 'Media updated successfully!' : 'Media saved successfully!';
                        this.showAlert(message, 'success');
                        document.getElementById('imagesForm').reset();
                        document.querySelector('#imagesForm input[name="edit_media_id"]').value = '';
                        this.handleMediaTypeChange();
                        this.loadMediaGallery();
                    } else {
                        this.showAlert(res.message || 'Error saving media', 'danger');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    this.showAlert('An error occurred', 'danger');
                })
                .finally(() => this.setButtonLoading(submitBtn, false));
            }

            handleMediaTypeChange(e) {
                const mediaType = document.querySelector('.media-type').value;
                const fileDiv = document.querySelector('.media-file-div');
                const videoDiv = document.querySelector('.media-video-div');
                const fileInput = document.querySelector('.media-file');
                const videoInput = document.querySelector('.media-video');

                if (mediaType === 'video') {
                    fileDiv.style.display = 'none';
                    videoDiv.style.display = 'block';
                    fileInput.required = false;
                    videoInput.required = true;
                } else {
                    fileDiv.style.display = 'block';
                    videoDiv.style.display = 'none';
                    fileInput.required = true;
                    videoInput.required = false;
                }
            }

            loadMediaGallery() {
                if (!this.collegeId) return;
                fetch(`<?php echo base_url('cp_admin/get_college_media'); ?>/${this.collegeId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    const mediaList = document.getElementById('mediaList');
                    mediaList.innerHTML = '';

                    if (res.status && res.media && res.media.length > 0) {
                        res.media.forEach(item => {
                            mediaList.appendChild(this.createMediaItem(item));
                        });
                    } else {
                        mediaList.innerHTML = '<p class="text-muted col-12">No media added yet</p>';
                    }
                });
            }

            createMediaItem(item) {
                const col = document.createElement('div');
                col.className = 'col-md-4 col-lg-3 mb-3';

                if (item.type === 'image') {
                    col.innerHTML = `
                        <div class="card h-100">
                            <img src="${this.baseUrl}${item.image}" class="card-img-top" alt="Gallery Image" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <p class="card-text small text-muted">${item.gallery_group_title}</p>
                                <button type="button" class="btn btn-sm btn-warning me-2" onclick="collegeForm.editMedia(${item.id})">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="collegeForm.deleteMedia(${item.id})">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    `;
                } else {
                    col.innerHTML = `
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center" style="height: 200px; background: #f0f0f0;">
                                <i class="bi bi-play-circle" style="font-size: 3rem; color: #ccc;"></i>
                            </div>
                            <div class="card-body">
                                <p class="card-text small text-muted">${item.gallery_group_title}</p>
                                <a href="${item.video_url}" target="_blank" class="btn btn-sm btn-info me-2">
                                    <i class="bi bi-link-45deg"></i> Watch
                                </a>
                                <button type="button" class="btn btn-sm btn-warning me-2" onclick="collegeForm.editMedia(${item.id})">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="collegeForm.deleteMedia(${item.id})">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    `;
                }

                return col;
            }

            editMedia(mediaId) {
                fetch(`<?php echo base_url('cp_admin/get_media_by_id'); ?>/${mediaId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status && res.media) {
                        const media = res.media;
                        document.querySelector('#imagesForm select[name="gallery_group_id"]').value = media.gallery_group_id;
                        document.querySelector('.media-type').value = media.type;
                        this.handleMediaTypeChange();
                        
                        if (media.type === 'image') {
                            document.querySelector('.media-file').value = '';
                        } else {
                            document.querySelector('.media-video').value = media.video_url;
                        }
                        
                        document.querySelector('#imagesForm input[name="edit_media_id"]').value = mediaId;
                        document.getElementById('imagesForm').scrollIntoView({ behavior: 'smooth' });
                        this.showAlert('Media loaded for editing', 'info');
                    }
                });
            }

            deleteMedia(mediaId) {
                if (!confirm('Are you sure you want to delete this media?')) return;

                fetch('<?php echo base_url('cp_admin/delete_college_media'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({id: mediaId})
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        this.showAlert('Media deleted successfully!', 'success');
                        this.loadMediaGallery();
                    } else {
                        this.showAlert(res.message || 'Error deleting media', 'danger');
                    }
                });
            }

            validateImagesForm() {
                const galleryGroup = document.querySelector('#imagesForm select[name="gallery_group_id"]').value;
                const mediaType = document.querySelector('.media-type').value;
                const editMediaId = document.querySelector('#imagesForm input[name="edit_media_id"]').value;

                if (!galleryGroup) {
                    this.showAlert('Please select a gallery group', 'danger');
                    return false;
                }

                if (mediaType === 'image') {
                    const imageFile = document.querySelector('.media-file').files;
                    if (!imageFile?.length && !editMediaId) {
                        this.showAlert('Please select an image', 'danger');
                        return false;
                    }
                } else {
                    const videoUrl = document.querySelector('.media-video').value;
                    if (!videoUrl) {
                        this.showAlert('Please enter a YouTube URL', 'danger');
                        return false;
                    }
                }

                return true;
            }

            // NEWS
            handleNewsFormSubmit(e) {
                e.preventDefault();
                if (!this.validateNewsForm()) return;

                const formData = new FormData(document.getElementById('newsForm'));
                const submitBtn = document.querySelector('#newsForm button[type="submit"]');
                const editNewsId = document.querySelector('#newsForm input[name="edit_news_id"]').value;

                this.setButtonLoading(submitBtn, true);

                fetch('<?php echo base_url('cp_admin/save_college_news'); ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        const message = editNewsId ? 'News updated successfully!' : 'News saved successfully!';
                        this.showAlert(message, 'success');
                        document.getElementById('newsForm').reset();
                        document.querySelector('#newsForm input[name="edit_news_id"]').value = '';
                        document.getElementById('currentNewsImageDiv').style.display = 'none';
                        document.querySelector('.editor-news-item').summernote('reset');
                        this.loadNewsGallery();
                    } else {
                        this.showAlert(res.message || 'Error saving news', 'danger');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    this.showAlert('An error occurred', 'danger');
                })
                .finally(() => this.setButtonLoading(submitBtn, false));
            }

            loadNewsGallery() {
                if (!this.collegeId) return;
                fetch(`<?php echo base_url('cp_admin/get_college_news'); ?>/${this.collegeId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    const newsList = document.getElementById('newsList');
                    newsList.innerHTML = '';

                    if (res.status && res.news && res.news.length > 0) {
                        res.news.forEach(item => {
                            newsList.appendChild(this.createNewsItem(item));
                        });
                    } else {
                        newsList.innerHTML = '<p class="text-muted col-12">No news added yet</p>';
                    }
                });
            }

            createNewsItem(item) {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4 mb-3';

                col.innerHTML = `
                    <div class="card h-100">
                        ${item.image ? `<img src="${this.baseUrl}${item.image}" class="card-img-top" alt="News" style="height: 200px; object-fit: cover;">` : ''}
                        <div class="card-body">
                            <h6 class="card-title">${item.title}</h6>
                            <p class="card-text small text-muted">By: ${item.author_name}</p>
                            <p class="card-text small">${item.description.replace(/<[^>]*>/g, '').substring(0, 100)}...</p>
                            <button type="button" class="btn btn-sm btn-warning me-2" onclick="collegeForm.editNews(${item.id})">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="collegeForm.deleteNews(${item.id})">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                `;

                return col;
            }

            editNews(newsId) {
                fetch(`<?php echo base_url('cp_admin/get_news_by_id'); ?>/${newsId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status && res.news) {
                        const news = res.news;
                        document.querySelector('#newsForm select[name="news_author_id"]').value = news.news_author_id;
                        document.querySelector('#newsForm input[name="news_item_title"]').value = news.title;
                        document.querySelector('.editor-news-item').summernote('code', news.description);
                        
                        if (news.image) {
                            document.getElementById('currentNewsImageDiv').style.display = 'block';
                            document.getElementById('currentNewsImage').src = this.baseUrl + news.image;
                            document.getElementById('currentNewsImageLink').href = this.baseUrl + news.image;
                        }
                        
                        document.querySelector('#newsForm input[name="edit_news_id"]').value = newsId;
                        document.getElementById('newsForm').scrollIntoView({ behavior: 'smooth' });
                        this.showAlert('News loaded for editing', 'info');
                    }
                });
            }

            deleteNews(newsId) {
                if (!confirm('Are you sure you want to delete this news?')) return;

                fetch('<?php echo base_url('cp_admin/delete_college_news'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ id: newsId })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        this.showAlert('News deleted successfully!', 'success');
                        this.loadNewsGallery();
                    } else {
                        this.showAlert(res.message || 'Error deleting news', 'danger');
                    }
                });
            }

            validateNewsForm() {
                const author = document.querySelector('#newsForm select[name="news_author_id"]').value;
                const title = document.querySelector('#newsForm input[name="news_item_title"]').value;
                const description = document.querySelector('.editor-news-item').value;

                if (!author || !title || !description) {
                    this.showAlert('Please fill in all required fields', 'danger');
                    return false;
                }

                return true;
            }

            // WHAT'S NEW
            handleWhatsNewFormSubmit(e) {
                e.preventDefault();
                if (!this.validateWhatsNewForm()) return;

                const formData = new FormData(document.getElementById('whatsnewForm'));
                const submitBtn = document.querySelector('#whatsnewForm button[type="submit"]');
                const editWhatsNewId = document.querySelector('#whatsnewForm input[name="edit_whatsnew_id"]').value;

                this.setButtonLoading(submitBtn, true);

                fetch('<?php echo base_url('cp_admin/save_college_whatsnew'); ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        const message = editWhatsNewId ? 'What\'s New updated successfully!' : 'What\'s New saved successfully!';
                        this.showAlert(message, 'success');
                        document.getElementById('whatsnewForm').reset();
                        document.querySelector('#whatsnewForm input[name="edit_whatsnew_id"]').value = '';
                        document.querySelector('.editor-whatsnew-item').summernote('reset');
                        this.loadWhatsNewGallery();
                    } else {
                        this.showAlert(res.message || 'Error saving What\'s New', 'danger');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    this.showAlert('An error occurred', 'danger');
                })
                .finally(() => this.setButtonLoading(submitBtn, false));
            }

            loadWhatsNewGallery() {
                if (!this.collegeId) return;
                fetch(`<?php echo base_url('cp_admin/get_college_whatsnew'); ?>/${this.collegeId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    const whatsnewList = document.getElementById('whatsnewList');
                    whatsnewList.innerHTML = '';

                    if (res.status && res.whatsnew && res.whatsnew.length > 0) {
                        res.whatsnew.forEach(item => {
                            whatsnewList.appendChild(this.createWhatsNewItem(item));
                        });
                    } else {
                        whatsnewList.innerHTML = '<p class="text-muted col-12">No What\'s New added yet</p>';
                    }
                });
            }

            createWhatsNewItem(item) {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4 mb-3';
                const courseName = item.course_id == 0 ? 'All' : item.course_title;

                col.innerHTML = `
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title">Course: ${courseName}</h6>
                            <p class="card-text small">${item.description.replace(/<[^>]*>/g, '').substring(0, 100)}...</p>
                            <button type="button" class="btn btn-sm btn-warning me-2" onclick="collegeForm.editWhatsNew(${item.id})">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="collegeForm.deleteWhatsNew(${item.id})">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                `;

                return col;
            }

            editWhatsNew(whatsnewId) {
                fetch(`<?php echo base_url('cp_admin/get_whatsnew_by_id'); ?>/${whatsnewId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status && res.whatsnew) {
                        const whatsnew = res.whatsnew;
                        document.querySelector('#whatsnewForm select[name="course_id"]').value = whatsnew.course_id;
                        document.querySelector('.editor-whatsnew-item').summernote('code', whatsnew.description);
                        document.querySelector('#whatsnewForm input[name="edit_whatsnew_id"]').value = whatsnewId;
                        document.getElementById('whatsnewForm').scrollIntoView({ behavior: 'smooth' });
                        this.showAlert('What\'s New loaded for editing', 'info');
                    }
                });
            }

            deleteWhatsNew(whatsnewId) {
                if (!confirm('Are you sure you want to delete this What\'s New?')) return;

                fetch('<?php echo base_url('cp_admin/delete_college_whatsnew'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ id: whatsnewId })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        this.showAlert('What\'s New deleted successfully!', 'success');
                        this.loadWhatsNewGallery();
                    } else {
                        this.showAlert(res.message || 'Error deleting What\'s New', 'danger');
                    }
                });
            }

            validateWhatsNewForm() {
                const course = document.querySelector('#whatsnewForm select[name="course_id"]').value;
                const description = document.querySelector('.editor-whatsnew-item').value;

                if (course === '' || !description) {
                    this.showAlert('Please fill in all required fields', 'danger');
                    return false;
                }

                return true;
            }

            // COURSES
            handleCoursesFormSubmit(e) {
                e.preventDefault();
                if (!this.validateCoursesForm()) return;

                const formData = new FormData(document.getElementById('coursesForm'));
                const selectedExams = $('#coursesEligibilityExams').val() || [];
                formData.delete('eligibility_exams[]');
                formData.set('eligibility_exams', selectedExams.join(', '));
                const submitBtn = document.querySelector('#coursesForm button[type="submit"]');
                const editCourseId = document.querySelector('#coursesForm input[name="edit_course_id"]').value;

                this.setButtonLoading(submitBtn, true);

                fetch('<?php echo base_url('cp_admin/save_college_course'); ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        const message = editCourseId ? 'Course updated successfully!' : 'Course saved successfully!';
                        this.showAlert(message, 'success');
                        document.getElementById('coursesForm').reset();
                        $('#coursesEligibilityExams').val(null).trigger('change');
                        document.querySelector('#coursesForm input[name="edit_course_id"]').value = '';
                        this.loadCoursesList();
                    } else {
                        this.showAlert(res.message || 'Error saving course', 'danger');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    this.showAlert('An error occurred', 'danger');
                })
                .finally(() => this.setButtonLoading(submitBtn, false));
            }

            loadCoursesList() {
                if (!this.collegeId) return;
                fetch(`<?php echo base_url('cp_admin/get_college_courses'); ?>/${this.collegeId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    const coursesList = document.getElementById('coursesList');
                    coursesList.innerHTML = '';

                    if (res.status && res.courses && res.courses.length > 0) {
                        res.courses.forEach(item => {
                            coursesList.appendChild(this.createCourseItem(item));
                        });
                    } else {
                        coursesList.innerHTML = '<p class="text-muted col-12">No courses added yet</p>';
                    }
                });
            }

            createCourseItem(item) {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4 mb-3';

                col.innerHTML = `
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title">${item.course_name}</h6>
                            <p class="card-text small"><strong>Fees:</strong> ${item.tuition_fees}</p>
                            <p class="card-text small"><strong>Eligibility (Graduation):</strong> ${item.eligibility_graduation}</p>
                            ${item.eligibility_exams ? `<p class="card-text small"><strong>Eligibility (Exams):</strong> ${item.eligibility_exams}</p>` : ''}
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-warning me-2" onclick="collegeForm.editCourse(${item.id})">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger" onclick="collegeForm.deleteCourse(${item.id})">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                return col;
            }

            editCourse(courseId) {
                fetch(`<?php echo base_url('cp_admin/get_course_by_id'); ?>/${courseId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status && res.course) {
                        const course = res.course;
                        document.querySelector('#coursesForm select[name="course_id"]').value = course.course_id;
                        document.querySelector('#coursesForm input[name="tuition_fees"]').value = course.tuition_fees;
                        document.querySelector('#coursesForm input[name="eligibility_graduation"]').value = course.eligibility_graduation;
                        const examsSelect = $('#coursesEligibilityExams');
                        const exams = (course.eligibility_exams || '')
                            .split(',')
                            .map(exam => exam.trim())
                            .filter(Boolean);
                        exams.forEach(exam => {
                            if (examsSelect.find(`option[value="${exam.replace(/"/g, '\\"')}"]`).length === 0) {
                                examsSelect.append(new Option(exam, exam, false, false));
                            }
                        });
                        examsSelect.val(exams).trigger('change');
                        document.querySelector('#coursesForm input[name="edit_course_id"]').value = courseId;
                        document.getElementById('coursesForm').scrollIntoView({ behavior: 'smooth' });
                        this.showAlert('Course loaded for editing', 'info');
                    }
                });
            }

            deleteCourse(courseId) {
                if (!confirm('Are you sure you want to delete this course?')) return;

                fetch('<?php echo base_url('cp_admin/delete_college_course'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ id: courseId })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status) {
                        this.showAlert('Course deleted successfully!', 'success');
                        this.loadCoursesList();
                    } else {
                        this.showAlert(res.message || 'Error deleting course', 'danger');
                    }
                });
            }

            validateCoursesForm() {
                const courseId = document.querySelector('#coursesForm select[name="course_id"]').value;
                const fees = document.querySelector('#coursesForm input[name="tuition_fees"]').value;
                const eligibility = document.querySelector('#coursesForm input[name="eligibility_graduation"]').value;

                if (!courseId || !fees || !eligibility) {
                    this.showAlert('Please fill in all required fields', 'danger');
                    return false;
                }

                return true;
            }

            validateBasicForm() {
                const required = ['college_name', 'title', 'college_website_url', 'is_featured', 'location_id'];

                for (let field of required) {
                    const element = document.getElementById(field);
                    if (!element || !element.value) {
                        this.showAlert(`Please fill in all required fields`, 'danger');
                        element?.focus();
                        return false;
                    }
                }

                if (!this.isEditMode) {
                    const files = ['home_image', 'logo', 'brochure'];
                    for (let file of files) {
                        const element = document.getElementById(file);
                        if (!element?.files?.length) {
                            this.showAlert(`Please upload ${file.replace('_', ' ')}`, 'danger');
                            return false;
                        }
                    }
                }

                return true;
            }

            enableAllTabs() {
                document.querySelectorAll('#collegeTabs .nav-link').forEach(tab => {
                    tab.classList.remove('disabled');
                    tab.removeAttribute('data-disabled');
                    tab.setAttribute('data-bs-toggle', 'tab');
                });
            }

            showAlert(message, type = 'info') {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
                alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;

                const container = document.querySelector('main.main');
                container.insertBefore(alertDiv, container.firstChild);

                setTimeout(() => {
                    if (alertDiv.parentElement) {
                        alertDiv.remove();
                    }
                }, 5000);
            }

            setButtonLoading(button, isLoading) {
                if (isLoading) {
                    button.disabled = true;
                    button.setAttribute('data-original-text', button.innerHTML);
                    button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving...';
                } else {
                    button.disabled = false;
                    button.innerHTML = button.getAttribute('data-original-text') || 'Save';
                }
            }
        }

        // Initialize form when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            window.collegeForm = new CollegeForm();
        });
    </script>

</body>
</html>