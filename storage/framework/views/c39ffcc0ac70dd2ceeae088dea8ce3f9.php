

<?php $__env->startSection('title', 'Become a Reporter | Prakash Prabhaw News'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/become/become.css')); ?>" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <section class="page-banner">
        <img class="banner-img" src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80" alt="Become a Reporter at PPN NEWS" />
        <div class="container">
            <div class="banner-copy">
                <nav class="page-crumb" aria-label="Breadcrumb">
                    <ul>
                        <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
                        <li class="crumb-separator" aria-hidden="true">/</li>
                        <li><a href="<?php echo e(url('become-repoter')); ?>" class="active" aria-current="page">Become a Reporter</a></li>
                    </ul>
                </nav>
                <h1>Become a Reporter</h1>
                <p>Join our newsroom and share the stories that matter. Register as a reporter and help us bring trusted news and ground reports to our readers.</p>
            </div>
        </div>
    </section>

    <section class="reporter-secB">
        <div class="container">
            <div class="reporter-card">
                <div class="heading">
                    <h3>Reporter <span>Registration</span></h3>
                    <p>Register with Prakash Prabhaw News to become a part of our reporting network. All fields marked with * are required.</p>
                </div>

                <form class="form reporter-form" action="" method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="form-grid">
                    <div class="form-group full photo-field">
                        <label for="rPhoto" class="photo-label">Profile Picture*</label>
                        <div class="photo-box">
                            <input type="file" id="rPhoto" name="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" aria-describedby="rPhotoHint" required />
                        </div>
                        <small id="rPhotoHint" class="photo-hint">JPG or PNG, maximum 1 MB</small>
                    </div>
                    <div class="form-group">
                        <input type="text" id="rName" name="name" placeholder=" " value="<?php echo e(old('name')); ?>" minlength="3" autocomplete="name" required />
                        <label for="rName">Full Name*</label>
                    </div>
                    <div class="form-group">
                        <input type="email" id="rEmail" name="email" placeholder=" " value="<?php echo e(old('email')); ?>" autocomplete="email" required />
                        <label for="rEmail">Email Address*</label>
                    </div>
                    <div class="form-group">
                        <input type="tel" id="rPhone" name="mobile" placeholder=" " value="<?php echo e(old('mobile')); ?>" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" autocomplete="tel-national" required />
                        <label for="rPhone">Mobile Number*</label>
                    </div>
                    <div class="form-group">
                        <select id="rGender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        <label for="rGender">Gender*</label>
                    </div>
                    <div class="form-group full">
                        <textarea id="rAddress" name="address" placeholder=" " minlength="10" required><?php echo e(old('address')); ?></textarea>
                        <label for="rAddress">Address*</label>
                    </div>
                    <div class="form-group">
                        <select id="rState" name="state" required>
                            <option value="">Select State</option>
                            <option value="uttar-pradesh">Uttar Pradesh</option>
                            <option value="delhi">Delhi</option>
                            <option value="bihar">Bihar</option>
                            <option value="madhya-pradesh">Madhya Pradesh</option>
                        </select>
                        <label for="rState">State*</label>
                    </div>
                    <div class="form-group">
                        <select id="rCity" name="city" required>
                            <option value="">Select City</option>
                            <option value="lucknow">Lucknow</option>
                            <option value="kanpur">Kanpur</option>
                            <option value="varanasi">Varanasi</option>
                        </select>
                        <label for="rCity">City*</label>
                    </div>
                    </div>

                    <div class="submit-grp">
                        <button type="submit" class="btn btn-primary">SUBMIT</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/become-repoter.blade.php ENDPATH**/ ?>