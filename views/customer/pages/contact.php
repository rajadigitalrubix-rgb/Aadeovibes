<?php
$pageTitle = 'Page';
require __DIR__ . '/layout_start.php';
?>

<p>We're here to help! If you have any questions or concerns, please reach out to us.</p>
        
        <div class="row mt-4" style="display: flex; gap: 2rem; flex-wrap: wrap;">
            <div class="col" style="flex: 1; min-width: 300px;">
                <h3>Get in Touch</h3>
                <p><strong>Email:</strong> support@aadeovibes.com</p>
                <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                <p><strong>Hours:</strong> Mon - Fri, 9am - 5pm EST</p>
            </div>
            
            <div class="col" style="flex: 1; min-width: 300px;">
                <form action="/contact" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea id="message" name="message" class="form-input" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary w-100">Send Message</button>
                </form>
            </div>
        </div>

<?php require __DIR__ . '/layout_end.php'; ?>