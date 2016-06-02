# 办公系统的 API 接口

## 文件结构

```text
api
|---includes
|   |---Action.class.php  注册和执行动作
|   \---User.class.php    用户类
|---module
|   |---module1           模块1
|   |   |---action1       动作1.1
|   |   \---action2       动作1.2
|   |---module2           模块2
|   |   \---action1       动作2.1
|   \---modulex           模块x
|       \---actionx       动作x.x
\---api.php               应用的主入口
```

一般来说，如果只需要添加一般的新功能，只需要修改 `module` 文件夹即可。

## API 格式

格式：`/api/module/action@key1=value1&key2=value2&...`
举例：`/api/user/logout@name=rex&age=21`

需要配置重写规则，使其被 rewrite 成：`/api/api.php?_module={module}&_action={action}&{params}`。

Apache 的参考写法：

```apache
<IfModule mod_rewrite.c>

    RewriteEngine on

    RewriteCond %{REQUEST_URI} api/(.+?)/(.+?)@(.+) [NC]
    RewriteRule api/(.+?)/(.+?)@(.*) /zfjoffice-test/api/api.php?_module=$1&_action=$2&$3 [L]

    RewriteCond %{REQUEST_URI} api/(.+?)/(.+) [NC]
    RewriteRule api/(.+?)/(.+) /zfjoffice-test/api/api.php?_module=$1&_action=$2 [L]

</IfModule>
```

## Module 的参考写法

```php
$UserLogoutAction = function($params) {
    // $params 数组中存了 URL 中 @ 后面的参数
    // 在这里填入你要执行的语句
    // 不要忘了 return 一个数组，这个数组会被直接当作 API 的返回结果
    return [
        'status' => 'ok',
        'msg' => '注销成功'
    ];
};

// 从这里注册一个动作，第一个参数格式是 module.action，第二个参数是上面写的函数，第三个参数是执行该动作所需的权限
Action::register('user.logout', $UserLogoutAction, []);
```

为了保证接口安全，上面的权限数组不可省略，若想添加公开动作请将其设置为空数组。
