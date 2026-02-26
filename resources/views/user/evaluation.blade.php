<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Evaluation - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/user/evaluation.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="dashboard-layout">
        <!-- Modal Popup -->
        <div id="termsModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <i class="fa-solid fa-file-lines" style="font-size: 32px; color: #667eea;"></i>
                    <h2>DepEd Order No. 19 s. 2025</h2>
                </div>
                <div class="modal-body" id="modalBody" onscroll="checkScrollPosition()">
                    <div class="order-number">
                        <strong>DepEd Order No. 19, s. 2025</strong><br>
                        <span style="color: #718096;">AMENDED QUALIFICATION STANDARDS FOR TEACHER I–III, MASTER TEACHER I–IV, AND SCHOOL PRINCIPAL I–IV POSITIONS, AND THE QUALIFICATION STANDARDS FOR NEWLY CREATED TEACHER IV–VII AND MASTER TEACHER V POSITIONS</span>
                    </div>

                    <p><strong>To:</strong> Undersecretaries, Assistant Secretaries, Bureau and Service Directors, Regional Directors, Schools Division Superintendents, Public Elementary and Secondary School Heads, All Others Concerned</p>

                    <p>
                        <strong>1.</strong> Consistent with the principle of competency-based human resource systems upheld by the Civil Service Commission (CSC) and the Department of Education (DepEd) through its Agency Merit Selection Plan (MSP) and in view of implementation of Executive Order (EO) No. 174, s. 2022, on Establishing the Expanded Career Progression System for Public School Teachers, DepEd, through the Bureau of Human Resource and Organizational Development, in coordination with the CSC, has reviewed the Qualification Standards (QS) for DepEd teaching and school principal positions.
                    </p>

                    <p>
                        <strong>2.</strong> The Department, through this Order, formally adopts CSC Resolution No. 2500471 dated May 28, 2025, which approved the revised QS for Teacher I to Teacher III, Master Teacher I to Master Teacher IV, and School Principal I to School Principal IV positions, as well as the QS for Teacher IV to Teacher VII and Master Teacher V positions created by virtue of EO No. 174, s. 2022.
                    </p>

                    <p>
                        <strong>3.</strong> This shall cover all school principals and teaching positions within the public basic education sector, both elementary and secondary levels (junior and senior high school), except Special Science Teacher (SST) and Special Needs Education Teacher (SNET) positions. All appointments to covered positions shall be governed by the DepEd Merit Selection Plan (MSP), along with subsequent guidelines on Recruitment, Selection, and Appointment (RSA), and applicable Civil Service rules. The existing QS for SST and SNET positions shall remain in effect unless otherwise modified or amended through subsequent issuances.
                    </p>

                    <p>
                        <strong>4.</strong> Effective immediately upon the issuance of this Order, all appointments, including promotion and reclassification of positions, shall strictly adhere to the amended and newly created QS. Vacant positions that were published or posted before the effectivity of this Order shall be processed under the QS in force at the time of their publication or posting.
                    </p>

                    <p>
                        <strong>5.</strong> A certified true copy of CSC Resolution No. 2500471 dated May 28, 2025, is attached and forms an integral part of this Order.
                    </p>

                    <p>
                        <strong>6.</strong> All existing provisions of relevant DepEd Orders, CSC rules and regulations, and other related issuances that are inconsistent with this Order are repealed, rescinded, or amended accordingly.
                    </p>

                    <p>
                        <strong>7.</strong> This Order shall take effect immediately from its approval and publication on the DepEd website. Certified copies of this Order shall be registered with the Office of the National Administrative Register (ONAR) at the University of the Philippines Law Center (UP LC), UP Diliman, Quezon City.
                    </p>

                    <p>
                        <strong>8.</strong> For more information, please contact the Bureau of Human Resource and Organizational Development–Human Resource Development Division, 4th Floor, Mabini Building, Department of Education Central Office, DepEd Complex, Meralco Avenue, Pasig City, through email at <a href="mailto:bhrod.hrdd@deped.gov.ph" style="color: #667eea;">bhrod.hrdd@deped.gov.ph</a> or telephone number (02) 8470-6630.
                    </p>

                    <p>
                        <strong>9.</strong> Immediate dissemination of and strict compliance with this Order is directed.
                    </p>

                    <p style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0; font-style: italic; color: #718096;">
                        By proceeding with this self-evaluation, you acknowledge that you have read and understood the provisions of DepEd Order No. 19, s. 2025 and agree to comply with the qualification standards and guidelines set forth herein.
                    </p>
                </div>
                <div class="modal-footer">
                    <div class="checkbox-container">
                        <input type="checkbox" id="agreeCheckbox" onchange="toggleProceedButton()" disabled>
                        <label for="agreeCheckbox" id="checkboxLabel" style="color: #cbd5e0;">Please scroll to the bottom to enable this checkbox</label>
                    </div>
                    <button id="proceedBtn" class="btn-proceed" onclick="proceedToEvaluation()" disabled>
                        Proceed to Evaluation
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <div style="text-align: center; margin-bottom: 15px;">
                    <img src="{{ asset('images/depedlogo.png') }}" alt="DepEd Logo" style="height: 60px; width: auto;">
                </div>
                <h2>DepEd System</h2>
                <p>ERF Self-Evaluation</p>
            </div>
            
            <div class="nav-menu">
                <div class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <span class="nav-icon"><i class="fa-solid fa-chart-line"></i></span>
                        Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('profile') }}" class="nav-link">
                        <span class="nav-icon"><i class="fa-solid fa-user"></i></span>
                        Profile
                    </a>
                </div>
            </div>
            
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1 class="content-title">Self-Evaluation</h1>
                <p class="content-subtitle">Complete your ERF self-evaluation form</p>
            </div>
            
            <div class="card">
                <h3 class="card-title">Select Target Position</h3>
                <p style="color: #718096; margin-bottom: 20px;">Please select the teaching position you want to achieve or evaluate yourself for.</p>
                
                <form method="POST" action="{{ route('evaluation.submit') }}" style="max-width: 600px;">
                    @csrf
                    
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #2d3748; font-size: 16px;">
                            Target Position <span style="color: #e53e3e;">*</span>
                        </label>
                        <select name="target_position" required style="width: 100%; padding: 12px 15px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 15px; color: #2d3748; background-color: white; cursor: pointer; transition: all 0.3s;">
                            <option value="" disabled selected>-- Select Position --</option>
                            @foreach($positionCategories as $category)
                                @php
                                    $categoryPositions = $positions->where('category', $category->name);
                                @endphp
                                @if($categoryPositions->count() > 0)
                                    <optgroup label="{{ $category->name }}">
                                        @foreach($categoryPositions as $position)
                                            <option value="{{ $position->title }}">{{ $position->title }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                        <small style="color: #718096; display: block; margin-top: 8px;">
                            Choose the position that aligns with your career goals and qualifications.
                        </small>
                    </div>
                    
                    <div style="display: flex; gap: 15px; margin-top: 30px;">
                        <button type="submit" style="flex: 1; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px 24px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 6px rgba(102, 126, 234, 0.3);">
                            Start Evaluation →
                        </button>
                        <a href="{{ route('dashboard') }}" style="flex: 0.4; display: flex; align-items: center; justify-content: center; background-color: #e2e8f0; color: #2d3748; padding: 14px 24px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 600; transition: all 0.3s;">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        function checkScrollPosition() {
            const modalBody = document.getElementById('modalBody');
            const checkbox = document.getElementById('agreeCheckbox');
            const checkboxLabel = document.getElementById('checkboxLabel');
            
            // Check if user has scrolled to the bottom (with 10px tolerance)
            if (modalBody.scrollHeight - modalBody.scrollTop <= modalBody.clientHeight + 10) {
                checkbox.disabled = false;
                checkboxLabel.textContent = 'I have read and understood DepEd Order No. 19, s. 2025';
                checkboxLabel.style.color = '#2d3748';
            }
        }

        function toggleProceedButton() {
            const checkbox = document.getElementById('agreeCheckbox');
            const proceedBtn = document.getElementById('proceedBtn');
            
            if (checkbox.checked) {
                proceedBtn.disabled = false;
                proceedBtn.classList.add('enabled');
            } else {
                proceedBtn.disabled = true;
                proceedBtn.classList.remove('enabled');
            }
        }

        function proceedToEvaluation() {
            const modal = document.getElementById('termsModal');
            modal.style.display = 'none';
            // Here you can add logic to show the actual evaluation form
            // For now, it just closes the modal
        }

        // Prevent closing modal by clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('termsModal');
            if (event.target == modal) {
                // Do nothing - user must agree to proceed
                return false;
            }
        }
    </script>
</body>
</html>
