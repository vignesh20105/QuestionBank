
<?php
include("connection.php");

$error = "";
$questionInput = "";
$answerInput = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $submittedQuestion = $_POST["question"] ?? null;
    $submittedAnswer = $_POST["answer"] ?? null;

    if (!is_string($submittedQuestion) || !is_string($submittedAnswer)) {

        $error = "Invalid form submission";

    } else {

        $questionInput = trim($submittedQuestion);
        $answerInput = trim($submittedAnswer);

        if ($questionInput === "" || $answerInput === "") {

            $error = "Please enter both question and answer";

        } elseif (preg_match('/^.{0,500}$/us', $questionInput) !== 1) {

            $error = "The question must be below 500 characters";

        } else {

            $sql = "INSERT INTO questions (question, answer) VALUES (?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt === false) {

                error_log("Question insert failed: " . mysqli_error($conn));

                $error = "Unable to save the question. Please try again";

            } else {

                if (
                    !mysqli_stmt_bind_param($stmt, "ss", $questionInput, $answerInput)
                    || !mysqli_stmt_execute($stmt)
                ) {

                    error_log("Question insert failed: " . mysqli_stmt_error($stmt));

                    mysqli_stmt_close($stmt);

                    $error = "Unable to save the question";

                } else {

                    mysqli_stmt_close($stmt);

                    header("Location: question.php?added=1");
                    exit;
                }
            }
        }
    }
}

$sql = "SELECT s_no, question, answer FROM questions ORDER BY s_no ASC";

$questions = mysqli_query($conn, $sql);

if ($questions === false) {

    error_log("Question list query failed: " . mysqli_error($conn));

    http_response_code(500);

    exit("Unable to load questions. Make sure the questions table has been created.");
}

function escapeHtml(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Interview Questions</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>

    <main class="container min-vh-100 py-4">

        <div class="col-12 col-md-10 col-lg-9 mx-auto">

            <h2 class="text-center mb-4">
                <b>Interview Questions</b>
            </h2>

          

            <?php if (isset($_GET["added"])): ?>

                <div class="alert alert-success" role="alert">
                    Question added successfully
                </div>

            <?php endif; ?>


           

            <?php if ($error !== ""): ?>

                <div class="alert alert-danger" role="alert">
                    <?= escapeHtml($error) ?>
                </div>

            <?php endif; ?>



            <form method="POST" action="question.php" class="card card-body mb-4">

                <div class="mb-3">

                    <label for="question" class="form-label">
                        Question
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="question"
                        name="question"
                        maxlength="500"
                        value="<?= escapeHtml($questionInput) ?>"
                        required>

                </div>


                <div class="mb-3">

                    <label for="answer" class="form-label">
                        Answer
                    </label>

                    <textarea
                        class="form-control"
                        id="answer"
                        name="answer"
                        rows="4"
                        required><?= escapeHtml($answerInput) ?></textarea>

                </div>


                <div>

                    <button type="submit" class="btn btn-primary">
                        Add Question
                    </button>

                </div>

            </form>



            <?php if (mysqli_num_rows($questions) === 0): ?>

                <p class="text-muted">
                    No questions have been added yet
                </p>

            <?php else: ?>

                <div class="accordion w-100" id="questionsAccordion">

                    <?php while ($row = mysqli_fetch_assoc($questions)): ?>

                        <?php $questionId = (int) $row["s_no"]; ?>

                        <div class="accordion-item">

                            <h2 class="accordion-header" id="heading<?= $questionId ?>">

                                <button
                                    class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#answer<?= $questionId ?>"
                                    aria-expanded="false"
                                    aria-controls="answer<?= $questionId ?>">

                                    <?= escapeHtml($row["question"]) ?>

                                </button>

                            </h2>


                            <div
                                id="answer<?= $questionId ?>"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading<?= $questionId ?>"
                                data-bs-parent="#questionsAccordion">

                                <div class="accordion-body">

                                    <?= nl2br(escapeHtml($row["answer"])) ?>

                                </div>

                            </div>

                        </div>

                    <?php endwhile; ?>

                </div>

            <?php endif; ?>

        </div>

    </main>

</body>

</html>
