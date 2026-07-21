<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sre sphere</title>
    <link href="./css/styles.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">

</head>

<body>

    <!--  -->

    <?php


    if (isset($_SESSION['id'])) { ?>

        <nav class="w-full h-[70px] shadow-lg bg-white-600 flex justify-between items-center md:px-[5%] px-5">
            <div class="h-[60px]">
                <img src="./assets/images/logo/sreesphere.png" alt="sresphere" class="max-h-[60px]" />
            </div>

            <section class="flex items-center gap-2 cursor-pointer relative group">
                <span
                    class="flex justify-center items-center w-[50px] h-[50px] rounded-full p-1 bg-gray-700 bg-opacity-30 text-black text-[calc(20px+.5vw)]">
                    <i class="fa-solid fa-user-tie"></i>
                </span>
                <section class="flex flex-col leading-[8px]">
                    <b class="text-xl text-primary capitalize"> <?php echo $_SESSION['username']; ?> </b>
                    <span> Admin </span>
                </section>

                <div class="py-2 w-[300px] absolute top-full right-0 hidden group-hover:flex">
                    <section
                        class="w-full flex flex-col gap-3 bg-white rounded-md shadow-lg p-5 border-[1px] border-gray-50">
                        <span> <?php echo $_SESSION['email']; ?> </span>
                        <a href="./backend/logout.php"
                            class="text-blue-500 hover:text-blue-800 hover:pl-3 duration-300 font-semibold">
                            Logout
                        </a>
                    </section>
                </div>
            </section>

            <section
                class="fixed top-0 left-0 h-screen max-w-[calc(200px+7vw)] w-full bg-white shadow-[10px_0px_10px_rgba(100,100,100,0.1)] flex flex-col">

                <div class="h-[70px] border-[1px] border-b-gray-50 flex justify-center items-center">
                    <img src="./assets/images/logo/sreesphere.png" alt="sresphere" class="max-h-[60px]" />
                </div>

                <section
                    class="flex flex-col py-5 gap-3 font-semibold text-[17px] max-h-[calc(100vh-70px)] overflow-y-auto vs">

                    <a href="" class="text-blue-500 duration-300 hover:pl-7 hover:text-blue-800 px-5">
                        Dashboard
                    </a>

                    <section class="bg-gray-50 flex flex-col gap-3 py-2 px-5">
                        <a href="./blogs.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Blogs
                        </a>

                        <a href="./blog-subject.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Blogs Category </a>
                    </section>

                    <section class="bg-red-50 flex flex-col gap-3 py-2 px-5">

                        <a href="./retreat-category.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Retreat Category
                        </a>

                        <a href="./retreat-data.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Retreat Data
                        </a>

                        <a href="./retreat.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Retreats
                        </a>
                    </section>

                    <section class="bg-purple-50 flex flex-col gap-3 py-2 px-5">
                        <a href="./theta-healings.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Theta Healing </a>

                        <a href="theta-healing-create.php"
                            class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800"> Create Theta Healing
                        </a>
                    </section>

                    <section class="bg-blue-50 flex flex-col gap-3 py-2 px-5">
                        <a href="./courses.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Courses
                        </a>
                    </section>

                    <section class="bg-blue-50 flex flex-col gap-3 py-2 px-5">
                        <a href="./bookings.php" class="text-blue-500 duration-300 hover:pl-3 hover:text-blue-800">
                            Bookings
                        </a>
                    </section>
                </section>
            </section>
        </nav>

    <?php }
    ?>