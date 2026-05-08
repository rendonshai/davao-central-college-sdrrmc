<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create 1-Year Plan - EduResQ</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #eef2f7, #f8f9fa);
    }

    .card {
        border-radius: 15px;
    }

    .form-control, .form-select {
        border-radius: 10px;
    }

    .btn {
        border-radius: 10px;
        padding: 10px 20px;
    }

    h4 {
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .card {
            padding: 20px 15px;
        }
    }
</style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">

            <div class="card shadow-lg p-4">

                <div class="text-center mb-4">
                    <h4 class="text-dark">Create 1-Year Emergency Preparedness Plan</h4>
                    <p class="text-muted mb-0">Office of the Students Affairs and Services Head</p>
                </div>

                <form method="POST" action="index.php?action=create_plan">

                    <div class="mb-3">
                        <label for="plan_title" class="form-label">Plan Title</label>
                        <input type="text" class="form-control" id="plan_title" name="plan_title" placeholder="Enter plan title" required>
                    </div>

                    <div class="mb-3">
                        <label for="plan_year" class="form-label">Plan Year</label>
                        <select class="form-select" id="plan_year" name="plan_year" required>
                            <option value="">Select Year</option>
                            <option value="2026">2026</option>
                            <option value="2027">2027</option>
                            <option value="2028">2028</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="objectives" class="form-label">Objectives</label>
                        <textarea class="form-control" id="objectives" name="objectives" rows="3" placeholder="Describe the main objectives of this plan" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="strategies" class="form-label">Strategies and Activities</label>
                        <textarea class="form-control" id="strategies" name="strategies" rows="4" placeholder="Detail the strategies and activities planned for the year" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="resources_needed" class="form-label">Resources Needed</label>
                        <textarea class="form-control" id="resources_needed" name="resources_needed" rows="3" placeholder="List required resources, budget, and support needed" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="timeline" class="form-label">Timeline</label>
                        <textarea class="form-control" id="timeline" name="timeline" rows="3" placeholder="Outline the timeline for implementation" required></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                        <button type="submit" class="btn btn-primary px-4">Save Plan</button>
                        <a href="index.php?action=home" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>